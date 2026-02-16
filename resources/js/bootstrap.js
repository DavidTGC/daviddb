import axios from 'axios';
import DataTable from 'datatables.net-bs5';

window.axios = axios;
window.DataTable = DataTable;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
