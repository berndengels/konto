
<td class="table-action">
    @if($model)
        @if($edit)
            <x-btn-edit route="{{ route($routePrefix . '.edit', $model->id) }}" />
        @endif
        @if($delete)
            <x-btn-delete route="{{ route($routePrefix . '.destroy', $model->id) }}" />
        @endif
    @endif
</td>
