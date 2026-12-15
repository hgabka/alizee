'use strict';

import SortableCollectionHandler from './sortableCollection';
require('bootstrap-3-typeahead');

class ProductPropertyCollectionHandlerClass
{
    constructor() {
        this.containerSelector = '.product-properties';
    }

    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: this.containerSelector,
        });

        sortHandler.init();
    }
}

let ProductPropertyCollectionHandler = new ProductPropertyCollectionHandlerClass();
export default ProductPropertyCollectionHandler;
