@extends('layoutspublic.app')

@section('content')
    <style>
        :root {
            --primary: #0f766e;
            /* teal-700 */
            --accent: #eab308;
            /* amber-500 */
            --muted: #f1f5f9;
            /* slate-100 */
            --muted-2: #eef2ff;
            /* indigo-50 like */
            --success: #059669;
            /* green-600 */
            --danger: #dc2626;
            /* red-600 */
            --card-border: #e6eef0;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff
        }

        .btn-primary:hover {
            filter: brightness(.95)
        }

        .btn-accent {
            background: var(--accent);
            color: #07120b
        }

        .btn-accent:hover {
            filter: brightness(.97)
        }

        .btn-danger {
            background: var(--danger);
            color: #fff
        }

        .btn-danger:hover {
            filter: brightness(.95)
        }

        .btn-avatar {
            background: var(--primary);
            color: #fff;
            padding: .5rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center
        }

        .nav-active {
            background: var(--muted);
            color: var(--primary);
            display: inline-flex
        }

        .icon-bg {
            background: var(--muted);
            border-radius: .5rem;
            padding: .6rem
        }

        .icon-color {
            color: var(--primary)
        }

        .icon-bg-success {
            background: #ecfdf5
        }

        .icon-color-success {
            color: var(--success)
        }

        .icon-bg-alt {
            background: var(--muted-2)
        }

        .icon-color-alt {
            color: #4f46e5
        }

        .rounded-lg {
            --tw-border-radius: 0.5rem
        }

        /* small visual tweak for card borders */
        .p-4.border {
            border-color: var(--card-border)
        }

        /* page background for contrast so white cards don't blend into page */
        .profile-page-bg {
            background: var(--muted)
        }

        /* card surface */
        .surface-card {
            background: #ffffff
        }
    </style>

    <div class="min-h-screen profile-page-bg py-12">
        <div class="max-w-7xl mx-auto p-6 grid grid-cols-12 gap-6 ">

            <!-- SIDEBAR USER -->
            <aside
                class="col-span-12 md:col-span-4 lg:col-span-3 surface-card shadow-lg rounded-2xl p-6 border border-gray-100">
                <div class="flex flex-col items-center text-center">
                    <div class="relative">
                        <img id="avatarPreview" src="{{ asset('images/avatar.jpg') }}" alt="Avatar"
                            class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-md">
                        <label for="avatarInput"
                            class="absolute -bottom-2 right-0 btn-avatar cursor-pointer shadow-lg hover:filter"
                            title="Ubah avatar">
                            <i class="fa-solid fa-camera"></i>
                        </label>
                        <form id="avatarForm" action="#" method="POST" enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input id="avatarInput" name="avatar" type="file" accept="image/*" class="hidden" />
                        </form>
                    </div>

                    <h2 class="mt-4 text-lg font-semibold">{{ Auth::user()->name ?? 'Nama Pengguna' }}</h2>
                    <p class="text-sm text-gray-500">{{ Auth::user()->email ?? 'email@domain.com' }}</p>
                    <p class="mt-1 text-xs text-gray-400">Member sejak
                        {{ optional(Auth::user()->created_at)->format('d M Y') ?? '-' }}</p>
                </div>

                <nav class="mt-6">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('profile') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium nav-active">
                                <i class="fa-solid fa-user text-base"></i>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="#edit-profile"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-gray-50"
                                onclick="scrollToForm(event)">
                                <i class="fa-solid fa-pen-to-square text-base text-gray-600"></i>
                                <span>Edit Profil</span>
                            </a>
                        </li>
                        <li>
                            <a href="#change-password"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-gray-50"
                                onclick="scrollToForm(event)">
                                <i class="fa-solid fa-key text-base text-gray-600"></i>
                                <span>Ganti Password</span>
                            </a>
                        </li>
                        <li>
                            <a href="#documents"
                                class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-gray-50"
                                onclick="scrollToForm(event)">
                                <i class="fa-solid fa-file-lines text-base text-gray-600"></i>
                                <span>Dokumen</span>
                            </a>
                        </li>
                        <li>
                            <button type="button" onclick="alert('Logout (static preview)')"
                                class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Keluar</span>
                            </button>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- MAIN CONTENT -->
            <main class="col-span-12 md:col-span-8 lg:col-span-9">
                <div class="surface-card shadow-lg rounded-2xl p-8 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-2xl font-bold">Profil Saya</h1>
                            <p class="text-sm text-gray-500">Kelola informasi akun dan data pribadi Anda.</p>
                        </div>
                    </div>

                    <!-- SUMMARY CARDS -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="p-4 border rounded-lg flex items-center gap-4">
                            <div class="p-3 icon-bg rounded-lg">
                                <i class="fa-solid fa-envelope icon-color"></i>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Email</div>
                                <div class="font-medium">{{ Auth::user()->email ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="p-4 border rounded-lg flex items-center gap-4">
                            <div class="p-3 icon-bg-success rounded-lg">
                                <i class="fa-solid fa-phone icon-color-success"></i>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">No. HP</div>
                                <div class="font-medium">{{ Auth::user()->phone ?? '-' }}</div>
                            </div>
                        </div>

                        <div class="p-4 border rounded-lg flex items-center gap-4">
                            <div class="p-3 icon-bg-alt rounded-lg">
                                <i class="fa-solid fa-briefcase icon-color-alt"></i>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Status</div>
                                <div class="font-medium">{{ Auth::user()->role ?? 'user' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- PROFILE DETAILS -->
                    <section id="profile-details">
                        <h2 class="text-lg font-semibold mb-3">Data Pribadi</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-3">
                                <div>
                                    <div class="text-sm text-gray-500">Nama Lengkap</div>
                                    <div class="font-medium">{{ Auth::user()->name ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Email</div>
                                    <div class="font-medium">{{ Auth::user()->email ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">No. Handphone</div>
                                    <div class="font-medium">{{ Auth::user()->phone ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <div class="text-sm text-gray-500">Alamat</div>
                                    <div class="font-medium">{{ Auth::user()->address ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Tanggal Lahir</div>
                                    <div class="font-medium">
                                        {{ optional(Auth::user()->tanggal_lahir)->format('d M Y') ?? '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Bank</div>
                                    <div class="font-medium">{{ Auth::user()->bank_name ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="border-t my-6"></div>

                    <!-- EDIT PROFILE FORM -->
                    <section id="edit-profile">
                        <h2 class="text-lg font-semibold mb-3">Edit Profil</h2>

                        <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <label class="text-sm font-medium">Nama Lengkap</label>
                                <input name="name" type="text" value="{{ old('name', Auth::user()->name ?? '') }}"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div>
                                <label class="text-sm font-medium">Email</label>
                                <input name="email" type="email" value="{{ old('email', Auth::user()->email ?? '') }}"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div>
                                <label class="text-sm font-medium">No. Handphone</label>
                                <input name="phone" type="text"
                                    value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div>
                                <label class="text-sm font-medium">Tanggal Lahir</label>
                                <input name="tanggal_lahir" type="date"
                                    value="{{ old('tanggal_lahir', optional(Auth::user()->tanggal_lahir)->format('Y-m-d') ?? '') }}"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div class="md:col-span-2">
                                <label class="text-sm font-medium">Alamat</label>
                                <textarea name="address" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2">{{ old('address', Auth::user()->address ?? '') }}</textarea>
                            </div>

                            <div class="md:col-span-2 flex items-center gap-3">
                                <button type="submit" class="btn-primary px-5 py-2 rounded-lg">Simpan Perubahan</button>
                                <button type="button" onclick="resetForm()"
                                    class="px-4 py-2 border rounded-lg">Batal</button>
                            </div>
                        </form>
                    </section>

                    <div class="border-t my-6"></div>

                    <!-- CHANGE PASSWORD -->
                    <section id="change-password">
                        <h2 class="text-lg font-semibold mb-3">Ganti Password</h2>
                        <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <div>
                                <label class="text-sm">Password Saat Ini</label>
                                <input name="current_password" type="password"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div>
                                <label class="text-sm">Password Baru</label>
                                <input name="password" type="password"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div>
                                <label class="text-sm">Konfirmasi Password</label>
                                <input name="password_confirmation" type="password"
                                    class="mt-1 block w-full border rounded-lg px-3 py-2" />
                            </div>

                            <div class="md:col-span-2">
                                <button type="submit" class="btn-danger px-5 py-2 rounded-lg">Perbarui Password</button>
                            </div>
                        </form>
                    </section>

                    <div class="border-t my-6"></div>

                    <!-- DOCUMENTS UPLOAD SECTION -->
                    <section id="documents">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-semibold">Dokumen Pendukung</h2>
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-full">Wajib: CV & KTP</span>
                        </div>

                        <form action="#" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                @php
                                    $documents = [
                                        [
                                            'id' => 'cv',
                                            'label' => 'Curriculum Vitae (CV)',
                                            'icon' => 'fa-file-lines',
                                            'required' => true,
                                        ],
                                        [
                                            'id' => 'ktp',
                                            'label' => 'KTP / Identitas',
                                            'icon' => 'fa-id-card',
                                            'required' => true,
                                        ],
                                        [
                                            'id' => 'ktm',
                                            'label' => 'Kartu Tanda Mahasiswa (KTM)',
                                            'icon' => 'fa-id-badge',
                                            'required' => false,
                                        ],
                                        [
                                            'id' => 'transkrip',
                                            'label' => 'Transkrip Nilai',
                                            'icon' => 'fa-file-lines',
                                            'required' => false,
                                        ],
                                        [
                                            'id' => 'portofolio',
                                            'label' => 'Portofolio',
                                            'icon' => 'fa-briefcase',
                                            'required' => false,
                                        ],
                                        [
                                            'id' => 'rekomendasi',
                                            'label' => 'Surat Rekomendasi Kampus',
                                            'icon' => 'fa-file-signature',
                                            'required' => false,
                                        ],
                                        [
                                            'id' => 'rapor',
                                            'label' => 'Rapor (Khusus SMA/SMK)',
                                            'icon' => 'fa-book-open',
                                            'required' => false,
                                        ],
                                        [
                                            'id' => 'sertifikat',
                                            'label' => 'Sertifikat Pendukung',
                                            'icon' => 'fa-certificate',
                                            'required' => false,
                                        ],
                                    ];
                                @endphp

                                @foreach ($documents as $doc)
                                    <div
                                        class="border rounded-xl p-4 hover:border-[#0f766e] transition-colors group relative bg-white">
                                        <div class="flex items-start gap-4">
                                            <div
                                                class="p-3 rounded-lg {{ $doc['required'] ? 'bg-red-50 text-red-600' : 'bg-gray-100 text-gray-600' }} group-hover:bg-[#0f766e]/10 group-hover:text-[#0f766e] transition-colors">
                                                <i class="fa-solid {{ $doc['icon'] }} text-xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <label for="{{ $doc['id'] }}"
                                                    class="block text-sm font-medium text-gray-900 mb-1 cursor-pointer">
                                                    {{ $doc['label'] }}
                                                    @if ($doc['required'])
                                                        <span class="text-red-500">*</span>
                                                    @endif
                                                </label>

                                                <input type="file" id="{{ $doc['id'] }}"
                                                    name="{{ $doc['id'] }}" class="hidden document-input"
                                                    accept=".pdf,.jpg,.jpeg,.png">

                                                <div class="text-xs text-gray-500 file-status"
                                                    id="status-{{ $doc['id'] }}">
                                                    Format: PDF/JPG (Max. 2MB)
                                                </div>
                                            </div>

                                            <label for="{{ $doc['id'] }}"
                                                class="cursor-pointer text-gray-400 hover:text-[#0f766e] p-2">
                                                <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach

                            </div>

                            <div class="mt-8 flex justify-end border-t pt-4">
                                <button type="submit"
                                    class="btn-primary px-6 py-3 rounded-lg flex items-center gap-2 shadow-lg shadow-[#0f766e]/20 hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                                    <i class="fa-solid fa-save"></i>
                                    Simpan Dokumen
                                </button>
                            </div>
                        </form>
                    </section>

                </div>
            </main>

        </div>
    </div>

    @push('scripts')
        <script>
            // Avatar preview and auto-submit (frontend-only)
            const avatarInput = document.getElementById('avatarInput');
            if (avatarInput) {
                avatarInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        document.getElementById('avatarPreview').src = ev.target.result;
                    }
                    reader.readAsDataURL(file);
                });
            }

            function scrollToForm(e) {
                e.preventDefault();
                const href = e.currentTarget.getAttribute('href');
                const el = document.querySelector(href);
                if (el) el.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }

            function resetForm() {
                const form = document.querySelector('#edit-profile form');
                if (form) form.reset();
            }

            // Document Upload Preview Filename
            const docInputs = document.querySelectorAll('.document-input');

            docInputs.forEach(input => {
                input.addEventListener('change', function(e) {
                    const fileName = e.target.files[0]?.name;
                    const statusEl = document.getElementById('status-' + this.id);

                    if (fileName) {
                        // Ubah teks status menjadi nama file dan beri warna hijau
                        statusEl.innerHTML =
                            `<span class="text-[#0f766e] font-medium flex items-center gap-1"><i class="fa-solid fa-file-circle-check"></i> ${fileName}</span>`;

                        // Opsional: Ubah border parent card
                        this.closest('.border').classList.add('border-[#0f766e]', 'bg-[#0f766e]/5');
                    }
                });
            });
        </script>
    @endpush
@endsection
