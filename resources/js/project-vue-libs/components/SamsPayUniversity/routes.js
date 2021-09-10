
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import AgencyList from './AgencyList.vue';
import AddNewAgent from './AddNewAgent.vue';
import AddNewMultipleAgent from './AddNewMultipleAgent.vue';
// import AddRegion from './Settings/AddRegion.vue';
import RegionList from './Settings/RegionList.vue';
import RegionalSupervisor from './Settings/RegionalSupervisor.vue';
import Intake from './Intake.vue';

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
      path: '/add-new-multiple-agent',
      component: AddNewMultipleAgent,
      name: 'AddNewMultipleAgent'
    },{
      path: '/settings/region-list',
      component: RegionList,
      name: 'RegionList'
    },{
      path: '/settings/regional-supervisor-list',
      component: RegionalSupervisor,
      name: 'RegionalSupervisor'
    },{
      path: '/intake',
      component: Intake,
      name: 'Intake'
    }
]