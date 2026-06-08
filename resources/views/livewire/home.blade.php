<div>
    <h1>halaman home
    </h1>
    @can('admin')
        <h1>halaman admin</h1>
    @endcan
    @guest
        <h1>halaman tamu</h1>
    @endguest
</div>
