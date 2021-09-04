export default {
    data () {
        return {
          loading: false,
          pagination: {
            currentPage: 1,
            totalRows: 0,
            // perPage: this.$store.state.commonObj.perPage,
            slOffset: 1
          },
          user: '',
          token: '',
          editItemId: 0,
          destroyCall: true,
        }
    },
    computed: {
        // loading () {
        //   return this.$store.state.commonObj.loading
        // },
        // listReload () {
        //   return this.$store.state.commonObj.listReload
        // },
        // loadingState () {
        //   if (this.listReload) {
        //     return true
        //   } else if (this.loading) {
        //       return true
        //   } else {
        //     return false
        //   }
        // },
    },
    watch: {
    },
    mounted () {
    },
    methods: {
      resetId () {
        this.editItemId = 0
      },
      paginationData (data) {
        this.pagination.currentPage = data.current_page
        this.pagination.totalRows = data.total
        this.pagination.slOffset = this.pagination.perPage * this.pagination.currentPage - this.pagination.perPage + 1
      },
      apiConfigMethod () {
        var ref=this;

        ref.$store.commit('setBaseUrl', ref.base_url);
        ref.$store.commit('setApiUrl', ref.api_url);

        var api_token=localStorage.getItem('api_token');    

        if(api_token){
          ref.$store.commit('setApiToken', api_token);
          ref.ajax_setup();
        }
      }
    },
    beforeDestroy () {
      if (this.destroyCall) {
        this.$store.dispatch('resetList', [])
      }
    }
}
