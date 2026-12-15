'use strict';

import SortableCollectionHandler from 'hgabka-utils/assets/js/sortable-collection/sortableCollection';

class ConnectionCollectionHandlerClass
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.product-connections'
        });

        sortHandler.init();
    }
}

let ConnectionCollectionHandler = new ConnectionCollectionHandlerClass();
export default ConnectionCollectionHandler;