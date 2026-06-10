import Alpine from 'alpinejs'
import Swal from 'sweetalert2'
import FormsAlpinePlugin from '../../vendor/filament/forms/dist/module.esm'

Alpine.plugin(FormsAlpinePlugin)
window.Alpine = Alpine
Alpine.start();

window.Swal = Swal;

