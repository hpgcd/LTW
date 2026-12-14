import { initResourceForm, initFineReference, requiredMark } from '../../../assets/js/form-page.js';
import { byId, query, fillOptions, plateDisplay, vehicleLabel, revealTemplates, imageUrl } from '../../../assets/js/dom.js';
import { openImageModal } from '../../../assets/js/common.js';

// Chuẩn bị các ô nhập của trang, sau đó gắn nút Lưu và submit.
export function initPage(page, data) {
    fillOptions(byId('vehicle_id'), data.vehicles, (vehicle) => {
        return plateDisplay(vehicle.license_plate) + ' · ' + vehicleLabel(vehicle.vehicle_type);
    });
    fillOptions(byId('violation_type_id'), data.types, (type) => type.code + ' · ' + type.name);
    initFineReference();
    initResourceForm(page, data);
}
