<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tracks' => null,
    'allowLibraryManage' => true,
    'initialTrackId' => null,
    'initialAudioUrl' => null,
    'initialAudioTitle' => '',
    'initialStartSec' => 0,
    'initialEndSec' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'tracks' => null,
    'allowLibraryManage' => true,
    'initialTrackId' => null,
    'initialAudioUrl' => null,
    'initialAudioTitle' => '',
    'initialStartSec' => 0,
    'initialEndSec' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $trackItems = ($tracks ?? collect())->map->toPickerArray()->values();
    $trimmerConfig = [
        'tracks' => $trackItems,
        'selectedTrackId' => $initialTrackId ? (int) $initialTrackId : null,
        'audioSrc' => $initialAudioUrl,
        'audioTitle' => $initialAudioTitle ?? '',
        'startSec' => (float) ($initialStartSec ?? 0),
        'endSec' => $initialEndSec !== null && $initialEndSec !== '' ? (float) $initialEndSec : null,
        'destroyBaseUrl' => url('/admin/tracks'),
    ];
?>

<?php if (! $__env->hasRenderedOnce('1f31876a-ed2c-4eb2-808f-c8eca28bc8f2')): $__env->markAsRenderedOnce('1f31876a-ed2c-4eb2-808f-c8eca28bc8f2'); ?>
<script>
    window.majaAudioTrimmer = function (config) {
        return {
            tracks: config.tracks || [],
            selectedTrackId: config.selectedTrackId ?? null,
            hasUploadedFile: false,
            saveToLibrary: true,
            deletingTrackId: null,
            audioSrc: config.audioSrc || null,
            audioTitle: config.audioTitle || '',
            startSec: Number(config.startSec || 0),
            endSec: config.endSec !== null && config.endSec !== undefined ? Number(config.endSec) : null,
            isPlaying: false,
            isTestingCut: false,
            currentTime: 0,
            duration: 0,
            audioElement: null,

            init() {
                this.audioElement = this.$refs.trimmerAudio;
                if (this.audioSrc) {
                    this.setupAudioListeners();
                }
            },

            selectLibraryTrack(track) {
                if (!track) return;
                if (this.audioSrc && this.audioSrc.startsWith('blob:')) {
                    try { URL.revokeObjectURL(this.audioSrc); } catch (err) {}
                }
                if (this.$refs.audioFileInput) {
                    this.$refs.audioFileInput.value = '';
                }
                this.hasUploadedFile = false;
                this.selectedTrackId = track.id;
                this.audioSrc = track.audio_url;
                this.audioTitle = track.display_title || track.title;
                this.startSec = Number(track.default_start_sec || 0);
                this.endSec = track.default_end_sec !== null && track.default_end_sec !== undefined ? Number(track.default_end_sec) : null;
                this.isPlaying = false;
                this.isTestingCut = false;
                this.currentTime = 0;
                this.duration = 0;

                this.$nextTick(() => {
                    this.setupAudioListeners();
                    if (this.$refs.trimmerAudio) {
                        this.$refs.trimmerAudio.load();
                    }
                });
            },

            async deleteLibraryTrack(track) {
                if (!track || !confirm('Hapus "' + (track.display_title || track.title) + '" dari Pustaka Musik?\n\nPesanan yang sudah terbit tetap aman.')) {
                    return;
                }
                this.deletingTrackId = track.id;
                try {
                    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                    const res = await fetch(config.destroyBaseUrl + '/' + track.id, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': tokenMeta ? tokenMeta.content : '',
                        },
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal menghapus lagu dari pustaka.');
                        return;
                    }
                    this.tracks = this.tracks.filter(t => Number(t.id) !== Number(track.id));
                    if (Number(this.selectedTrackId) === Number(track.id)) {
                        this.selectedTrackId = null;
                    }
                    if (typeof showToast === 'function') {
                        showToast(data.message);
                    }
                } catch (e) {
                    alert('Gangguan jaringan saat menghapus lagu.');
                } finally {
                    this.deletingTrackId = null;
                }
            },

            handleFileUpload(e) {
                const file = e.target.files[0];
                if (!file) {
                    this.hasUploadedFile = false;
                    return;
                }

                if (this.audioSrc && this.audioSrc.startsWith('blob:')) {
                    try { URL.revokeObjectURL(this.audioSrc); } catch (err) {}
                }

                this.selectedTrackId = null;
                this.hasUploadedFile = true;
                this.audioSrc = URL.createObjectURL(file);
                if (!this.audioTitle || this.tracks.some(t => t.display_title === this.audioTitle || t.title === this.audioTitle)) {
                    this.audioTitle = file.name.replace(/\.[^/.]+$/, '');
                }

                this.startSec = 0;
                this.endSec = null;
                this.isPlaying = false;
                this.isTestingCut = false;
                this.currentTime = 0;
                this.duration = 0;

                this.$nextTick(() => {
                    this.setupAudioListeners();
                });
            },

            setupAudioListeners() {
                const el = this.$refs.trimmerAudio;
                if (!el) return;
                this.audioElement = el;

                el.onloadedmetadata = () => {
                    this.duration = Math.floor(el.duration || 0);
                };

                el.ontimeupdate = () => {
                    this.currentTime = el.currentTime;
                    if (this.isTestingCut && this.endSec !== null && el.currentTime >= this.endSec) {
                        el.currentTime = this.startSec;
                        el.play().catch(() => {});
                    }
                };

                el.onended = () => {
                    this.isPlaying = false;
                    this.isTestingCut = false;
                };

                el.onpause = () => {
                    this.isPlaying = false;
                };

                el.onplay = () => {
                    this.isPlaying = true;
                };
            },

            togglePlay() {
                const el = this.$refs.trimmerAudio;
                if (!el) return;
                this.isTestingCut = false;
                if (this.isPlaying) {
                    el.pause();
                } else {
                    el.play().catch(() => {});
                }
            },

            testCutSection() {
                const el = this.$refs.trimmerAudio;
                if (!el) return;
                el.currentTime = this.startSec;
                this.isTestingCut = true;
                el.play().catch(() => {});
            },

            seekAudio(val) {
                const el = this.$refs.trimmerAudio;
                if (!el) return;
                el.currentTime = parseFloat(val);
            },

            setStartFromCurrent() {
                const sec = Math.floor(this.currentTime);
                this.startSec = sec;
                if (this.endSec !== null && this.endSec <= this.startSec) {
                    this.endSec = null;
                }
            },

            setEndFromCurrent() {
                const sec = Math.ceil(this.currentTime);
                if (sec > this.startSec) {
                    this.endSec = sec;
                }
            },

            resetToFull() {
                this.startSec = 0;
                this.endSec = null;
                const el = this.$refs.trimmerAudio;
                if (el) {
                    el.currentTime = 0;
                }
            },

            adjustStart(delta) {
                this.startSec = Math.max(0, this.startSec + delta);
                const el = this.$refs.trimmerAudio;
                if (el) {
                    el.currentTime = this.startSec;
                }
            },

            adjustEnd(delta) {
                if (this.endSec === null && this.duration > 0) {
                    this.endSec = this.duration;
                }
                if (this.endSec !== null) {
                    this.endSec = Math.max(this.startSec + 1, this.endSec + delta);
                }
            },

            formatTime(seconds) {
                if (!seconds || isNaN(seconds) || seconds < 0) return '00:00';
                const m = Math.floor(seconds / 60);
                const s = Math.floor(seconds % 60);
                return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
            }
        };
    };
</script>
<?php endif; ?>

<div
    x-data="majaAudioTrimmer(<?php echo \Illuminate\Support\Js::from($trimmerConfig)->toHtml() ?>)"
    class="space-y-4"
>
    <!-- Hidden inputs for backend submission -->
    <input type="hidden" name="selected_track_id" :value="selectedTrackId ?? ''">
    <input type="hidden" name="audio_start_sec" :value="startSec">
    <input type="hidden" name="audio_end_sec" :value="endSec !== null ? endSec : ''">

    <!-- Reusable Track Library Picker -->
    <div class="rounded-2xl bg-night-bg border border-border-subtle p-4 space-y-3">
        <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2">
            <div>
                <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold block">Pustaka Musik Reusable</span>
                <p class="text-xs text-neutral-300">Pilih lagu yang sudah tersimpan agar tidak perlu upload ulang</p>
            </div>
            <?php if($allowLibraryManage): ?>
                <a
                    href="<?php echo e(route('admin.tracks.index')); ?>"
                    target="_blank"
                    class="px-3 py-1.5 rounded-xl bg-night-surface hover:bg-white/10 text-neutral-300 border border-border-subtle font-mono text-[11px] transition inline-flex items-center gap-1.5 shrink-0"
                >
                    <i class="fa-solid fa-music text-[10px] text-accent"></i>
                    <span>Kelola Pustaka</span>
                </a>
            <?php endif; ?>
        </div>

        <div x-show="tracks.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
            <template x-for="track in tracks" :key="track.id">
                <div
                    @click="selectLibraryTrack(track)"
                    class="group relative p-3 rounded-xl border cursor-pointer transition flex items-start justify-between gap-2 select-none"
                    :class="Number(selectedTrackId) === Number(track.id)
                        ? 'border-primary bg-primary/20 ring-1 ring-primary/40'
                        : 'border-border-subtle hover:border-primary/40 bg-night-surface'"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-compact-disc text-xs shrink-0" :class="Number(selectedTrackId) === Number(track.id) ? 'text-accent animate-spin' : 'text-neutral-400'"></i>
                            <p class="text-xs font-semibold text-cream truncate" x-text="track.title"></p>
                        </div>
                        <p class="text-[10px] font-mono text-neutral-400 truncate mt-0.5" x-text="(track.artist || 'Maja Library') + ' • ' + track.category"></p>
                    </div>
                    <?php if($allowLibraryManage): ?>
                        <button
                            type="button"
                            @click.stop="deleteLibraryTrack(track)"
                            :disabled="deletingTrackId === track.id"
                            title="Hapus dari pustaka musik"
                            class="w-6 h-6 rounded-lg bg-night-bg hover:bg-rose-950 text-neutral-400 hover:text-rose-300 border border-border-subtle flex items-center justify-center text-[10px] shrink-0 cursor-pointer disabled:opacity-50 transition"
                        >
                            <i class="fa-solid" :class="deletingTrackId === track.id ? 'fa-spinner fa-spin' : 'fa-xmark'"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </template>
        </div>

        <div x-show="tracks.length === 0" class="text-[11px] font-mono text-neutral-400 py-1">
            Belum ada lagu di pustaka. Upload lagu di bawah dan centang simpan ke pustaka agar bisa dipakai ulang.
        </div>
    </div>

    <!-- Upload Input and Title Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <div>
                <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">
                    Atau Unggah File Lagu Baru (MP3/WAV/M4A)
                </label>
                <input
                    x-ref="audioFileInput"
                    type="file"
                    name="audio_file"
                    accept="audio/mp3,audio/wav,audio/ogg,audio/m4a,audio/*"
                    @change="handleFileUpload($event)"
                    class="w-full text-xs font-mono text-neutral-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-primary file:text-cream file:text-xs hover:file:bg-primary-dark cursor-pointer bg-night-bg p-1.5 rounded-xl border border-border-subtle"
                >
            </div>

            <?php if($allowLibraryManage): ?>
                <label
                    x-show="hasUploadedFile"
                    x-cloak
                    class="flex items-center gap-2 p-2.5 rounded-xl bg-night-bg border border-primary/40 cursor-pointer"
                >
                    <input
                        type="checkbox"
                        name="save_to_track_library"
                        value="1"
                        x-model="saveToLibrary"
                        class="rounded border-border-muted bg-night-surface text-primary focus:ring-primary"
                    >
                    <span class="text-[11px] font-mono text-cream">
                        Simpan lagu ini ke <strong>Pustaka Musik</strong> (reusable untuk pesanan lain)
                    </span>
                </label>
            <?php endif; ?>
        </div>

        <div>
            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">
                Judul Lagu / Artis
            </label>
            <input
                type="text"
                name="audio_title"
                x-model="audioTitle"
                placeholder="Contoh: Glenn Fredly - Kisah Romantis"
                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary transition"
            >
        </div>
    </div>

    <!-- Hidden Audio Tag for Decoding & Playback -->
    <template x-if="audioSrc">
        <audio x-ref="trimmerAudio" :src="audioSrc" preload="metadata" class="hidden"></audio>
    </template>

    <!-- INTERACTIVE AUDIO TRIMMER / CUTTER WORKSPACE -->
    <div
        x-show="audioSrc"
        x-cloak
        class="rounded-2xl bg-gradient-to-br from-[#0c120c] via-night-bg to-[#121c12] border-2 border-primary/40 p-4 sm:p-5 shadow-2xl space-y-4"
    >
        <!-- Header Info -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-border-subtle">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-primary/30 text-accent flex items-center justify-center text-sm border border-primary/50 shrink-0">
                    <i class="fa-solid fa-scissors"></i>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-cream text-sm flex items-center gap-1.5">
                        <span>Editor Potong Lagu (Audio Trimmer)</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-accent/20 text-accent border border-accent/40 font-mono font-semibold">Live Cutter</span>
                    </h4>
                    <p class="text-[11px] text-neutral-300" x-text="audioTitle || 'Pratinjau Audio Musik'"></p>
                </div>
            </div>

            <!-- Time Display -->
            <div class="flex items-center gap-2 font-mono text-xs text-right">
                <span class="px-2.5 py-1 rounded-lg bg-night-surface border border-border-subtle text-accent font-bold" x-text="formatTime(currentTime) + ' / ' + formatTime(duration)">
                    00:00 / 00:00
                </span>
            </div>
        </div>

        <!-- Audio Scrubber & Main Player Control -->
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="togglePlay()"
                    class="w-10 h-10 rounded-xl bg-primary hover:bg-primary-dark text-cream flex items-center justify-center transition shadow-md shadow-primary/30 shrink-0 cursor-pointer active:scale-95"
                    :title="isPlaying ? 'Jeda Musik' : 'Putar Musik'"
                >
                    <i class="fa-solid" :class="isPlaying ? 'fa-pause' : 'fa-play text-xs pl-0.5'"></i>
                </button>

                <div class="flex-1 space-y-1">
                    <input
                        type="range"
                        min="0"
                        :max="duration > 0 ? duration : 100"
                        step="0.1"
                        :value="currentTime"
                        @input="seekAudio($event.target.value)"
                        class="w-full h-2 bg-neutral-800 rounded-lg appearance-none cursor-pointer accent-accent"
                    >
                    <div class="flex justify-between text-[10px] font-mono text-neutral-400">
                        <span>Mulai: <strong class="text-accent" x-text="formatTime(startSec)"></strong></span>
                        <span x-show="isTestingCut" class="text-amber-300 font-bold animate-pulse">● Sedang Menguji Bagian Cut</span>
                        <span>Selesai: <strong class="text-accent" x-text="endSec !== null ? formatTime(endSec) : 'Sampai Habis'"></strong></span>
                    </div>
                </div>

                <button
                    type="button"
                    @click="testCutSection()"
                    class="px-3.5 py-2 rounded-xl bg-emerald-950/80 hover:bg-emerald-900 text-emerald-300 border border-emerald-600/70 text-xs font-mono font-bold transition flex items-center gap-1.5 shadow-md active:scale-95 shrink-0 cursor-pointer"
                    :class="{ 'ring-2 ring-emerald-400': isTestingCut }"
                    title="Tes putar hanya bagian yang di-potong"
                >
                    <i class="fa-solid fa-play text-[10px]"></i>
                    <span>Tes Cut</span>
                </button>
            </div>
        </div>

        <!-- CUT SETTINGS DUAL-CARD -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
            <div class="p-3.5 rounded-xl bg-night-surface/90 border border-border-subtle space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-semibold text-neutral-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-flag text-emerald-400 text-[11px]"></i>
                        <span>Titik Mulai Putar</span>
                    </span>
                    <span class="font-mono text-sm font-bold text-emerald-300" x-text="formatTime(startSec) + ' (' + Math.floor(startSec) + 's)'"></span>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap">
                    <button
                        type="button"
                        @click="setStartFromCurrent()"
                        class="flex-1 py-1.5 px-2 rounded-lg bg-emerald-900/60 hover:bg-emerald-800 text-emerald-200 border border-emerald-700/60 text-[11px] font-mono font-semibold transition flex items-center justify-center gap-1 cursor-pointer active:scale-95"
                    >
                        <i class="fa-solid fa-location-crosshairs text-[10px]"></i>
                        <span>Ambil Posisi Saat Ini</span>
                    </button>
                    <button
                        type="button"
                        @click="adjustStart(-5)"
                        class="py-1.5 px-2 rounded-lg bg-night-bg text-neutral-300 hover:text-white border border-border-subtle text-[10px] font-mono transition cursor-pointer"
                    >-5s</button>
                    <button
                        type="button"
                        @click="adjustStart(5)"
                        class="py-1.5 px-2 rounded-lg bg-night-bg text-neutral-300 hover:text-white border border-border-subtle text-[10px] font-mono transition cursor-pointer"
                    >+5s</button>
                </div>
                <p class="text-[10px] text-neutral-400">Musik akan langsung mulai diputar pada detik ini saat undangan/surat dibuka.</p>
            </div>

            <div class="p-3.5 rounded-xl bg-night-surface/90 border border-border-subtle space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-semibold text-neutral-300 flex items-center gap-1.5">
                        <i class="fa-solid fa-flag-checkered text-rose-400 text-[11px]"></i>
                        <span>Titik Selesai (Cut Off)</span>
                    </span>
                    <span class="font-mono text-sm font-bold text-rose-300" x-text="endSec !== null ? formatTime(endSec) + ' (' + Math.floor(endSec) + 's)' : 'Sampai Habis'"></span>
                </div>

                <div class="flex items-center gap-1.5 flex-wrap">
                    <button
                        type="button"
                        @click="setEndFromCurrent()"
                        class="flex-1 py-1.5 px-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-200 border border-rose-800/60 text-[11px] font-mono font-semibold transition flex items-center justify-center gap-1 cursor-pointer active:scale-95"
                    >
                        <i class="fa-solid fa-location-crosshairs text-[10px]"></i>
                        <span>Ambil Posisi Saat Ini</span>
                    </button>
                    <button
                        type="button"
                        @click="resetToFull()"
                        class="py-1.5 px-2 rounded-lg bg-night-bg text-neutral-300 hover:text-white border border-border-subtle text-[10px] font-mono transition cursor-pointer"
                    >Sampai Habis</button>
                    <button
                        type="button"
                        @click="adjustEnd(-5)"
                        class="py-1.5 px-2 rounded-lg bg-night-bg text-neutral-300 hover:text-white border border-border-subtle text-[10px] font-mono transition cursor-pointer"
                    >-5s</button>
                    <button
                        type="button"
                        @click="adjustEnd(5)"
                        class="py-1.5 px-2 rounded-lg bg-night-bg text-neutral-300 hover:text-white border border-border-subtle text-[10px] font-mono transition cursor-pointer"
                    >+5s</button>
                </div>
                <p class="text-[10px] text-neutral-400">Ketika mencapai detik ini, musik akan otomatis mengulang kembali dari titik mulai (loop).</p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/components/story/audio-trimmer.blade.php ENDPATH**/ ?>