'use strict';

import SortableCollectionHandler from 'hgabka-utils/assets/js/sortable-collection/sortableCollection';

class ProductFileCollectionHandler
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.product-files'
        });

        sortHandler.init();
    }
}

let productFileCollectionHandler = new ProductFileCollectionHandler();
export default productFileCollectionHandler;