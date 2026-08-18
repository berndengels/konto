@extends('layouts.default')

@section('title', 'Giro-Recipienten')
@section('content')
    @if($data->total() > 0)
        {!! $data->links() !!}
        <x-table :items="$data"
                 :sortable="['name' => 'Name']"
                 :fields="['ID','Name','Kontonummer','Fixkosten']"
                 isSmall hasActions
        >
            @foreach($data as $item)
                <tr>
                    @bindData($item)
                    <x-td field="id" />
                    <x-td field="name" />
                    <x-td field="kontonummer" />
                    <x-td field="fixed" icon />
                    @endBindData
                    <x-action routePrefix="recipients" edit delete />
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
    Edit.toggle("/recipients/toggle", "fixed", true);
});
</script>
@endpush
