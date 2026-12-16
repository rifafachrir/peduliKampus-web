<dialog id="popup-konfirmasi-logout" x-ref="popupLogout" aria-labelledby="judul-konfirmasi-logout"
    class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-xl border bg-white p-0 text-[#202420] shadow-xl backdrop:bg-black/60">
    <form method="POST" action="{{ route('logout') }}" class="p-5 sm:p-6">
        @csrf

        <h2 id="judul-konfirmasi-logout" class="text-lg font-bold">Yakin ingin keluar?</h2>

        <div class="mt-5 flex flex-wrap justify-end gap-2 text-sm font-semibold">
            <button type="button" autofocus x-on:click="$refs.popupLogout.close()"
                class="rounded-md border px-4 py-2 hover:bg-stone-100">Batal</button>
            <button type="submit" class="rounded-md bg-red-700 px-4 py-2 text-white hover:bg-red-800">Keluar</button>
        </div>
    </form>
</dialog>
