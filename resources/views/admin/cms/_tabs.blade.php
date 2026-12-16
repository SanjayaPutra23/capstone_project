<div class="flex flex-wrap items-center gap-2 border-b border-border-subtle pb-3">
    <a
        href="{{ route('admin.cms.pages.index') }}"
        class="px-4 py-2 rounded-[10px] text-[13px] font-semibold transition {{ request()->routeIs('admin.cms.pages.*') ? 'bg-primary-600 text-white shadow-xs' : 'bg-white border border-border-subtle text-brand-500 hover:border-primary-500' }}"
    >
        Halaman &amp; Profil Usaha
    </a>
    <a
        href="{{ route('admin.cms.services.index') }}"
        class="px-4 py-2 rounded-[10px] text-[13px] font-semibold transition {{ request()->routeIs('admin.cms.services.*') ? 'bg-primary-600 text-white shadow-xs' : 'bg-white border border-border-subtle text-brand-500 hover:border-primary-500' }}"
    >
        Layanan Usaha
    </a>
    <a
        href="{{ route('admin.cms.portfolios.index') }}"
        class="px-4 py-2 rounded-[10px] text-[13px] font-semibold transition {{ request()->routeIs('admin.cms.portfolios.*') ? 'bg-primary-600 text-white shadow-xs' : 'bg-white border border-border-subtle text-brand-500 hover:border-primary-500' }}"
    >
        Galeri &amp; Portofolio
    </a>
</div>
