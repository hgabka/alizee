'use strict';

import SortableCollectionHandler from './sortableCollection';

class RecommendationCollectionHandlerClass
{
    init() {
        let sortHandler = new SortableCollectionHandler({
            containerSelector: '.product-recommends'
        });

        sortHandler.init();
    }
}

let RecommendationCollectionHandler = new RecommendationCollectionHandlerClass();
export default RecommendationCollectionHandler;