
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import AgencyList from './AgencyList.vue';
import AddNewAgent from './AddNewAgent.vue';
import AddRegion from './Settings/AddRegion.vue';
import RegionList from './Settings/RegionList.vue';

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
    },{
      path: '/settings/add-region',
      component: AddRegion,
      name: 'AddRegion'
    },{
      path: '/settings/region-list',
      component: RegionList,
      name: 'RegionList'
    }
]