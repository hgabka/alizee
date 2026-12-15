'use strict';

class PartnerEditHandler {
    constructor() {
        this.typeChooser = $('input[type="radio"][name$="[retailerType]"]');
    }

    init() {
        $('input[type="radio"][name$="[retailerType]"]').change(_ => alert(7));
    }
}

let partnerEditHandler = new PartnerEditHandler();
export default partnerEditHandler;