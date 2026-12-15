'use strict';


import DynamicCollectionHandler from 'hgabka-utils/assets/js/dynamic-collection/dynamicCollection.js';

class ProductLabelCollectionHandlerClass
{
    constructor() {
        this.collectionSelector = '.collection-labels';
    }

    init() {
        let collectionHandler = new DynamicCollectionHandler({
            containerSelector: this.collectionSelector,
        });

        collectionHandler.init();
        $('.sonata-collection-add').on('click', e => {
            setTimeout(_ => collectionHandler.initCollection($(this.collectionSelector)), 500);
        });
    }
}

let ProductLabelCollectionHandler = new ProductLabelCollectionHandlerClass();
export default ProductLabelCollectionHandler;