'use strict';

class OrderListHandlerClass {
    constructor() {
        this.containerSelector = '.order-list-body';
        this.infoButtonSelector = '.order-info';
        this.infoBoxSelector = '.order-info-container';
    }

    init() {
        $(this.containerSelector + ' ' + this.infoButtonSelector).hover(
            e => {
                let $link = $(e.currentTarget);
                let id = $link.data('id');
                let $layer = $(this.containerSelector + ' ' + this.infoBoxSelector + '[data-id="' + id + '"]');
                $layer.show();

                if ($layer.offset().top + $layer.height() > $(window).scrollTop() + window.innerHeight) {
                    $layer.offset({top: $(window).scrollTop() + window.innerHeight - $layer.height() - 50, left: $layer.offset().left});
                }
            },
            e => {
                let $link = $(e.currentTarget);
                let id = $link.data('id');
                let $layer = $(this.containerSelector + ' ' + this.infoBoxSelector + '[data-id="' + id + '"]');
                $layer.hide();
            }
        );
    }
}

let OrderListHandler = new OrderListHandlerClass();
export default OrderListHandler;