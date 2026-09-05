@extends('layouts.default')

@section('title', 'Giro-Recipienten')
@section('content')
    @if($data->total() > 0)
        <div class="row">
            <div class="col float-start">
                {!! $data->links() !!}
            </div>
            <div class="col">Total: {{ $data->total() }}</div>
            <div class="col float-end">
                <a class="btn btn-sm btn-primary" href="{{ route('recipients.create') }}">Neuer Recipient</a>
                <a class="btn btn-sm btn-primary" class="ms-2" href="{{ route('konto.importRecipients') }}">Import Recipients</a>
            </div>
        </div>
        <x-table :items="$data"
                 :sortable="['name' => 'Name']"
                 :fields="['ID','Name','Kontonummer','Verwendung','Fixkosten','Fixe Einnahme']"
                 isSmall hasActions
        >
            @foreach($data as $item)
                <tr>
                    @bindData($item)
                    <x-td field="id" />
                    <x-td field="name" />
                    <x-td field="kontonummer" />
                    <x-td field="payments" count center />
                    <x-td field="fixed_expense" bool selector="switchExpense" />
                    <x-td field="fixed_income" bool selector="switchIncome" />
                    @endBindData
                    <x-action routePrefix="admin.recipients" edit delete />
                </tr>
            @endforeach
        </x-table>
        {!! $data->links() !!}
    @else
        <h5>Keine Daten vorhanden</h5>
    @endif
@endsection

@push('inline-scripts')
<script>
$(document).ready(() => {
    Edit.toggle("/recipients/toggle", "fixed_expense", true, 'i.switchExpense');
    Edit.toggle("/recipients/toggle", "fixed_income", true, 'i.switchIncome');
});
</script>
@endpush
