@extends('layouts.default')

@section('title', 'Giro-Konto')
@section('header', ' Giro-Konto DE40 1005 0000 0014 1083 72')
@section('content')
    @if($data->total() > 0)
        <div>
            <x-form id="frm" name="frm" class="m-0 p-0" :action="route('konto')" method="post">
                <x-form-group class="d-flex p-0 m-0" inline>
                    <x-form-select class="m-1 d-inline-block" id="recipient" name="recipient[]" label="Wer"
                                   :options="$recipients" :default="$recipient" multiple />
                    <x-form-select class="m-1 d-inline-block" id="bookinkTexts" name="bookinkText[]" label="Buchungs-Text"
                                   :options="$bookinkTexts" :default="$bookinkText" multiple />
                    <x-form-select class="m-1 d-inline-block" id="modus" name="modus" label="Einnahmen oder Ausgaben"
                                   :options="$modi" :default="$modus" />
                    <x-form-input class="m-1 ml-3" type="date" name="start" label="Von" :value="$start" />
                    <x-form-input class="m-1" type="date" name="end" label="Bis" :value="$end" />
                    <x-form-submit class="m-1" name="filter" label="Filter" value="1" />
                    <x-form-input class="m-1" type="button" name="reset" value="Reset" />
                </x-form-group>
                <x-form-group class="d-inline-block p-0 my-0" inline>
                    <x-form-input class="m-1 col-12 btn btn-sm btn-primary" type="submit" name="group" value="groupBy Wer" />
                </x-form-group>
            </x-form>
        </div>
        {{ $data->appends($appends->except(['page','_token'])->toArray())->links() }}

        <h5>Treffer: {{ $count }}
            <span class="ml-5 text-primary"><b>Einnahmen {{ number_format($sumRevenue, 2, ',', '.') }} €</b></span>
            <span class="ml-5 text-danger"><b>Ausgaben {{ number_format($sumExpenses, 2, ',', '.') }} €</b></span>
            <span class="ml-5 text-success"><b>Gewinn {{ number_format($profit, 2, ',', '.') }} €</b></span>
        </h5>
        <table class="tblItems mt-0">
            <tr>
                <th>@sortablelink('buchungstag')</th>
                <th>@sortablelink('wer')</th>
                <th>buchungstext</th>
                <th>@sortablelink('betrag')</th>
            </tr>
        @foreach ($data as $item)
            <tr class="trItem" data-id="{{ $item->id }}">
                <td>{{ $item->buchungstag ? $item->buchungstag->format('d.m.Y') : null }}</td>
                <td>{{ $item->recipient ? $item->recipient->name : $item->wer }}</td>
                <td>{{ $item->buchungstext }}</td>
                <td>{{ number_format($item->betrag, 2, ',', '.') }} €</td>
            </tr>
        @endforeach
        </table>
        {{ $data->appends($appends->except(['page','_token'])->toArray())->links() }}
    @else
        <h5>Keine Daten vorhanden</h5>
    @endif
@endsection

@push('inline-scripts')
<script>
    const $tooltip = $('#tooltip');
    $(document).ready(() => {
        $("input[name=reset]").click(e => location.href = "{{ route('konto') }}")
        $('#modus').change(() => document.frm.submit());
        @if(!$group)
        $('.trItem').click(e => {
            let $tr = $(e.target).parent('tr'),
                id = $tr.data('id'),
                url = '/konto/' + id
            ;
            $tooltip.load(url).show().click(() => $(this).hide());
        });
    })
    @endif
</script>
@endpush
