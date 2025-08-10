/* Add here all your JS customizations */
$(function () {

/* **************************************** *
 * Functions INIT
 * **************************************** */
list_editable();
list_draggable();



/* **************************************** *
 * Functions
 * **************************************** */
// editable
function list_editable(){

    if (!$('.list-editable').length) return;

    $.fn.editable.defaults.mode = 'inline';

    $('.list-editable').each(function(){
        var $this = $(this);

        $this.editable({
            validate: function(value){
                if ($.trim(value) == '1') {
                    return '이미 등록된 카테고리입니다.';
                }
            }
        });
    })
}



// draggable
function list_draggable(){

    if ($('.list-draggable').length) {
        $('body').css('overflow','auto');
    }

    $('.list-draggable').each(function(){

        var $this = $(this);

        $this.sortable({
            revert: true,
            cursor: 'grabbing',
            handle: '.list-draggable-handle',
            items: '> table > tbody > tr:not(".list-comingsoon")',
            start: function(e, ui) {
                $('body').css('overflow','auto');
                ui.placeholder.width(ui.item.width());
                ui.placeholder.height(ui.item.height());
                ui.placeholder.css('visibility', 'visible');
                ui.placeholder.css('background', '#f1f1f1');
            },
        });

    })

    $('.list-comingsoon').disableSelection();
}



})
