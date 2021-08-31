
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';

export default [
    {
      path: '/',
      component: Login,
      name: 'Login'
    },{
      path: '/dashboard',
      component: Dashboard
    }
]