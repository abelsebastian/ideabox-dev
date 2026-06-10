<div class="absolute text-white transition ease-in-out bg-gray-900 print:hidden md:sticky nav">
  <div class="p-5">
    <div class="mb-5 logo">
      <img src="{{asset('img/logo-white.svg')}}" alt="ksum logo" class="h-20 mx-auto">
    </div>

    <aside>
      <x-menu label="Users" permissions="admin:users:view" route="admin.users">
        <x-tabler.user></x-tabler.user>
      </x-menu>

      <x-menu label="Roles" permissions="admin:roles:view" route="admin.roles">
        <x-tabler.role></x-tabler.role>
      </x-menu>

      <x-menu label="Applications" permissions="admin:applications:view" route="admin.applications">
        <x-tabler.role></x-tabler.role>
      </x-menu>

      <x-menu label="Cohorts" permissions="admin:cohorts:view" route="admin.cohorts">
        <x-tabler.role></x-tabler.role>
      </x-menu>

      <x-menu label="Experts" permissions="admin:experts:view" route="admin.experts">
        <x-tabler.role></x-tabler.role>
      </x-menu>

      <x-menu label="Cluster" permissions="admin:cluster:view" route="admin.cluster">
        <x-tabler.role></x-tabler.role>
      </x-menu>

      <x-menu label="Dashboard" permissions="user:dashboard:view" route="user.dashboard">
        <x-tabler.home class="w-5 h-5"></x-tabler.home>
      </x-menu>

      <x-menu label="Dashboard" permissions="expert:dashboard:view" route="expert.dashboard">
        <x-tabler.home class="w-5 h-5"></x-tabler.home>
      </x-menu>

      <x-menu label="Dashboard" permissions="clusterco:dashboard:view" route="cluster.dashboard">
        <x-tabler.home class="w-5 h-5"></x-tabler.home>
      </x-menu>

       <x-menu label="Applications" permissions="clusterco:dashboard:view" route="cluster.applications">
        <x-tabler.home class="w-5 h-5"></x-tabler.home>
      </x-menu>

       <x-menu label="Add Experts" permissions="clusterco:expertadd:view" route="cluster.experts">
        <x-tabler.home class="w-5 h-5"></x-tabler.home>
      </x-menu>



      @auth
        @if(!auth()->user()->uid)

          <x-menu label="Link Unique ID" permissions="user:dashboard:view" route="linkuid">
            <x-tabler.edit class="w-5 h-5"></x-tabler.edit>
          </x-menu>

        @endif
      @endauth

      <x-menu label="Profile" permissions="user:dashboard:view" route="profile">
        <x-tabler.edit class="w-5 h-5"></x-tabler.edit>
      </x-menu>

    </aside>

  </div>
</div>
<div class="nav-overlay"></div>