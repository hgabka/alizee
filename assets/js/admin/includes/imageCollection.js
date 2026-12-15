'use strict';

import SortableCollectionHandler from 'hgabka-utils/assets/js/sortable-collection/sortableCollection';

class ProductImageCollectionHandlerClass
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.product-images'
        });

        sortHandler.init();
    }
}

let ProductImageCollectionHandler = new ProductImageCollectionHandlerClass();
export default ProductImageCollectionHandler;