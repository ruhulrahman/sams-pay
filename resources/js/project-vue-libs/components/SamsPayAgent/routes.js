
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import AgentSignup from './AgentSignup.vue';

export default [
    {
      path: '/',
      component: Login,
      name: 'Login'
    },{
      path: '/dashboard',
      component: Dashboard
    },{
      path: '/sign-up',
      component: AgentSignup,
      name: 'AgentSignup'
    }
]