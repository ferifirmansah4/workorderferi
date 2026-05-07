<ul class="nav">

<div class="sidebar-profile text-center py-4">

<img 
src="{{ asset('assets/images/faces/pp.jpeg') }}"
style="
width:90px;
height:90px;
border-radius:50%;
object-fit:cover;
border:3px solid white;
box-shadow:0 0 10px rgba(0,0,0,0.4);
">

<h6 class="mt-2 text-white mb-0">{{ session('nama') }}</h6>
<small class="text-light">Admin</small>

</div>

<li class="nav-item">
<a class="nav-link" href="/dashboard">
<span class="menu-title">Dashboard</span>
<i class="mdi mdi-home menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/admin">
<span class="menu-title">Admin</span>
<i class="mdi mdi-account menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/pelanggan">
<span class="menu-title">Pelanggan</span>
<i class="mdi mdi-account-multiple menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/teknisi">
<span class="menu-title">Teknisi</span>
<i class="mdi mdi-wrench menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/paket">
<span class="menu-title">Paket</span>
<i class="mdi mdi-cube-outline menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/transaksi">
<span class="menu-title">Transaksi</span>
<i class="mdi mdi-file-document menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/laporan">
<span class="menu-title">Laporan</span>
<i class="mdi mdi-printer menu-icon"></i>
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/odp">
<span class="menu-title">ODP</span>
<i class="mdi mdi-map-marker menu-icon"></i>
</a>
</li>

<li class="nav-item">
<form action="{{ route('logout') }}" method="POST">
@csrf
<button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
<span class="menu-title">Logout</span>
<i class="mdi mdi-logout menu-icon"></i>
</button>
</form>
</li>

</ul>