
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';
import AgentSignup from './AgentSignup.vue';
import AccountSettings from './AccountSettings.vue';
import AddStudent from './AddStudent.vue';
import StudentList from './StudentList.vue';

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
    },{
      path: '/account-settings',
      component: AccountSettings,
      name: 'AccountSettings'
    },{
      path: '/add-student',
      component: AddStudent,
      name: 'AddStudent'
    },{
      path: '/student-list',
      component: StudentList,
      name: 'StudentList'
    }
]