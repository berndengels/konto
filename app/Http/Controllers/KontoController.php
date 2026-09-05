<?php
namespace App\Http\Controllers;

use App\Libs\CSVReader;
use App\Models\Konto;
use App\Models\Recipient;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Resources\KontoResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use App\Exceptions\WrongUploadException;

class KontoController extends Controller
{
    use CSVReader;

    protected $recipients;
    protected $bookingTexts;
    protected $minDate;
    protected $maxDate;
    protected $modi = [
        null => 'Bitte wählen',
        '+' => 'Einnahmen',
        '-' => 'Ausgaben',
        '--' => 'Fixe Ausgabe',
        '++' => 'Fixe Einnahme',
    ];

    public function __construct()
    {
        $this->recipients = Recipient::select('id','name')
            ->orderBy('name')
            ->get()
            ->keyBy('id')
            ->map->name->prepend('--Bitte wählen--', '');

        $this->bookingTexts = Konto::select('id','buchungstext')
            ->orderBy('buchungstext')
            ->groupBy('buchungstext')
            ->get()
            ->keyBy('buchungstext')
            ->map->buchungstext;

        $dates = Konto::query()
            ->selectRaw('MIN(buchungstag) start, MAX(buchungstag) end')
            ->get()
            ->first()
        ;
        $this->minDate = $dates->start;
        $this->maxDate = $dates->end;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $recipient  = $request->post('recipient');
        $bookinkText = $request->post('bookinkText');
        $group  = $request->post('group');
        $start  = $request->post('start');
        $end    = $request->post('end');
        $modus  = $request->post('modus');
        $sort   = $request->input('sort');
        $direction   = $request->input('direction');
        $filter = $request->input('filter');

        /**
         * @var $query Builder
         */
        $query = Konto::with(['recipient'])->sortable();

        if(count($request->post()) > 0) {
            if($group) {
                $query->groupBy('recipient_id')->selectRaw('id, recipient_id, SUM(betrag) AS betrag');
            }

            if($start) {
                $query->whereDate('buchungstag','>=', $start);
            }

            if($end) {
                $query->whereDate('buchungstag','<=', $end);
            }

            if($recipient) {
                $query->whereHas('recipient', fn(Builder $q) => $q->whereIn('id', $recipient));
            }

            if($bookinkText) {
                $query->where('buchungstext', 'like', $bookinkText);
            }

            if($modus) {
                switch ($modus) {
                    case '++':
                        $query->whereHas('recipient', fn(Builder $q) => $q->whereFixedIncome(true));
                        break;
                    case '--':
                        $query->whereHas('recipient', fn(Builder $q) => $q->whereFixedExpense(true));
                        break;
                    case '+':
                    case '-':
                    $query->where('betrag',('+' === $modus) ? '>' : '<',0);
                        break;
                }
            }
        }

        $all = $query->get();

        $sumRevenue = $all->filter(fn($item) => $item['betrag'] > 0)->sum(fn($item) => $item['betrag']);
        $sumExpenses = $all->filter(fn($item) => $item['betrag'] < 0)->sum(fn($item) => $item['betrag']);

        $profit = $sumRevenue + $sumExpenses;
        $appends = [
            'recipient'  => $recipient,
            'bookinkText'  => $bookinkText,
            'group'  => $group,
            'start'  => $start,
            'end'  => $end,
            'modus'  => $modus,
            'filter'    => $filter,
            'sort'  => $sort,
            'direction' => $direction,
        ];
        $count  = $all->count();
        $data   = $query->paginate(100)->appends($appends);
        $recipients   = $this->recipients;
        $bookinkTexts = $this->bookingTexts;
        $modi   = $this->modi;

        return view('admin.konto.index', [
            'data'  => $data,
            'count'  => $count,
            'recipients'  => $recipients,
            'modi'  => $modi,
            'bookinkTexts' => $bookinkTexts,
            'sumRevenue'    => $sumRevenue,
            'sumExpenses'   => $sumExpenses,
            'profit'    => $profit,
            'appends' => collect($appends)->filter(fn($v) => $v),
            ...$appends,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param Konto $konto
     * @return Response
     */
    public function show(Konto $konto)
    {
        $str = '"Umsatz getätigt von";"Belegdatum";"Buchungsdatum";"Originalbetrag";"Originalwährung";"Umrechnungskurs";"Buchungsbetrag";"Buchungswährung";"Transaktionsbeschreibung";"Transaktionsbeschreibung Zusatz";"Buchungsreferenz";"Gebührenschlüssel";"Länderkennzeichen";"BAR-Entgelt+Buchungsreferenz";"AEE+Buchungsreferenz";"Abrechnungskennzeichen"';
        return response()->view('admin.konto.show-ajax', compact('konto','str'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('admin.konto.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $file = $request->file('file');
        $fileName = date('ymdHi').'-'.strtolower($file->getClientOriginalName());
        $path = Storage::disk('database')->putFileAs('', $file, $fileName);
        $csvFile = storage_path('app/database/uploads') . "/$path";
        $this->except = ['auftragskonto'];
        $this->convertToDate = ['buchungstag','valutadatum'];
        $this->convertToDecimal = ['betrag'];

        try {
            $recipients = Recipient::select('id','name')->orderBy('name')->get()->keyBy('name')->map->id->toArray();
            $data = $this->csv2Array($csvFile);

            foreach($data as $idx => $item) {
                if('' === $item['wer'] && 'ENTGELTABSCHLUSS' === $item['buchungstext'] && '10050000' === $item['blz']) {
                    $item['wer'] = 'ENTGELTABSCHLUSS';
                    $data[$idx]['wer'] = 'ENTGELTABSCHLUSS';
                }
                $data[$idx]['recipient_id'] = $recipients[$item['wer']] ?? null;
            }

            if($data) {
                Konto::insertOrIgnore($data);
                @unlink($csvFile);


            }
        } catch(WrongUploadException $e) {
            return view('admin.konto.create', ['error' => $e->getMessage()]);
        }
        catch(Exception $e) {
//            @unlink($csvFile);
            throw new Exception($e);
        }

        return redirect()->route('konto');
    }

    public function importRecipients()
    {
//        DB::connection('mysql')->table('recipients')->truncate();

        Konto::select('recipient_id','wer','kontonummer')
            ->whereNotNull('wer')
            ->groupBy('wer')
            ->orderBy('wer')
            ->get()
            ->each(function (Konto $k) {
                $recipientExisting = Recipient::select()
                    ->where('name','like', $k->wer)
                    ->first();

                $data = [
                    'name'  => $k->wer,
                    'kontonummer'   => $k->kontonummer,
                ];

                if($recipientExisting) {
                    $recipientExisting->update($data);
                    $recipientExisting->refresh();

                    $recipient = $recipientExisting;
                } else {
                    $recipient = Recipient::create($data);
                }

                if($recipient) {
                    Konto::where('wer','like', $recipient->name)
                        ->where('recipient_id', '=', 0)
                        ->orWhereNull('recipient_id')
                        ->update(['recipient_id' => $recipient->id]);
                }
            });

        return redirect()->route('recipients.index');
    }
}
