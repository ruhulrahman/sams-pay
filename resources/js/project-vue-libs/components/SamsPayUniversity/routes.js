
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import AgencyList from './AgencyList.vue';
import AddNewAgent from './AddNewAgent.vue';

export default [
    {
      path: '/',
      component: Login,
      name: 'Login'
    },{
      path: '/dashboard',
      component: Dashboard
    },{
      path: '/agency-list',
      component: AgencyList,
      name: 'AgencyList'
    },{
      path: '/add-new-agent',
      component: AddNewAgent,
      name: 'AddNewAgent'
    }
]