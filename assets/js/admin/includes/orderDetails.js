'use strict';


require('../../../css/admin/orderDetails.scss');

class OrderDetailsHandlerClass {
    constructor() {
        this.basicDataFormHolder = '#order-basic-data-form-holder';
        this.basicDataModalSelector = '#order-basic-data-modal';
        this.basicDataSubmitButtonSelector = '#order-basic-data-submit';
        this.containerSelector = '.order-details';

    }

    init() {

    }
}

let OrderDetailsHandler = new OrderDetailsHandlerClass();
export default OrderDetailsHandler;