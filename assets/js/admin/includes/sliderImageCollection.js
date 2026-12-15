'use strict';

import SortableCollectionHandler from 'hgabka-utils/assets/js/sortable-collection/sortableCollection';

class SliderImageCollectionHandlerClass
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.slider-images'
        });

        sortHandler.init();
    }
}

let SliderImageCollectionHandler = new SliderImageCollectionHandlerClass();
export default SliderImageCollectionHandler;