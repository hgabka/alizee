'use strict';

class ProductPackagingHandlerClass {
    constructor() {
        this.containerSelector = '.product-packagings';
        this.boxSelector = '.product-packaging-box'
        this.moreToggleLinkSelector = '.product-packaging-more-toggle';
        this.moreContainerSelector = '.product-packaging-more';

        this.showBlock = this.showBlock.bind(this);
    }

    showBlock($block) {
        $block.show();
        $block.closest(this.boxSelector).find(this.moreToggleLinkSelector).find('span').text('elrejtése');
    }

    init() {
        $(this.containerSelector).on('click', this.boxSelector + ' ' + this.moreToggleLinkSelector, e => {
           e.preventDefault();

           let $link = $(e.currentTarget);
           let $box = $('#' + $link.data('id'));

           if ($box.is(':visible')) {
              $link.find('span').text('mutatása');
           } else {
               $link.find('span').text('elrejtése');
           }
           $box.slideToggle();
        });

        $(this.moreContainerSelector).each((index, element) => {
            let $block = $(element);
            if ($block.find('.sonata-ba-field-error-messages').length) {
                this.showBlock($block);
            }
        });

        $('.sonata-collection-add').click(_ => {
            setTimeout(_ => {
                let $block = $(this.boxSelector + ' ' + this.moreContainerSelector).last();
                this.showBlock($block);
            }, 200);
        });
    }
}

let ProductPackagingHandler = new ProductPackagingHandlerClass();
export default ProductPackagingHandler;