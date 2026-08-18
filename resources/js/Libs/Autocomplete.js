
class Autocomplete {
	init(apiUrl, routePrefix = null, routeSufix = null, selector = '#autocomplete', selectorList = '#listAutocomplete') {
        $(selector).keyup(e => {
            const $autocomplete = $(e.target), $v = $autocomplete.val();
            if($v.length > 1) {
                let frm = new FormData();
                frm.append('search', $v);
                axios.post(apiUrl, frm)
                    .then(resp => {
                        const $listAutocomplete = $(selectorList);
                        if(resp.data.success && resp.data.items) {
                            $listAutocomplete.removeClass('d-none').empty();

                            $.each(resp.data.items, (id, name) => {
                                let $li = $('<li>');
                                $li.attr('data-value', id).text(name).appendTo($listAutocomplete);
                            });
                            $listAutocomplete.click(e => {
                                let $t = $(e.target);
                                if(routePrefix) {
                                    switch(routePrefix) {
                                        case '/edit':
                                        case '/show':
                                            location.href = routePrefix + '/' + $t.val() +  "/edit";
                                            break;
                                    }
                                }
                                $autocomplete.val($t.text());
                                let $inpId = $autocomplete.next('input[name="id"]');
                                if($inpId) {
                                    console.info('id', $t.data('value'))
                                    $inpId.val($t.data('value'));
                                }
                                $listAutocomplete.addClass('d-none').empty();
                            })
                        } else {
                            $listAutocomplete.addClass('d-none').empty();
                        }
                    })
                    .catch(err => console.error(err))
            }
        });
	}
}
export default Autocomplete
