'use strict';

import SortableCollectionHandler from 'hgabka-utils/assets/js/sortable-collection/sortableCollection';

class ProductPackagingCollectionHandlerClass
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.product-packagings'
        });

        sortHandler.init();
    }
}

let ProductPackagingCollectionHandler = new ProductPackagingCollectionHandlerClass();
export default ProductPackagingCollectionHandler;