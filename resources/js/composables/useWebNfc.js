import { reactive, onUnmounted } from 'vue';

export function useWebNfc(cooldownMs = 2000) {
    const isSecure = typeof window !== 'undefined' ? window.isSecureContext : false;
    const isSupported = typeof window !== 'undefined' && 'NDEFReader' in window && isSecure;

    const state = reactive({
        isSupported,
        isSecure,
        isScanning: false,
        sensorStatus: isSupported ? 'SIAP PINDAI' : 'TIDAK TERSEDIA',
        errorMessage: isSupported
            ? ''
            : 'Browser/Perangkat Tidak Mendukung Web NFC - Gunakan Pencarian Manual',
        startScan: null,
        stopScan: null,
    });

    let abortController = null;
    let lastUid = '';
    let lastReadAt = 0;

    const stopScan = () => {
        if (abortController) {
            abortController.abort();
            abortController = null;
        }
        state.isScanning = false;
        if (state.isSupported) {
            state.sensorStatus = 'SIAP PINDAI';
        }
    };

    const startScan = async (onTagRead) => {
        if (!state.isSupported) {
            state.sensorStatus = 'TIDAK TERSEDIA';
            state.errorMessage =
                'Browser/Perangkat Tidak Mendukung Web NFC - Gunakan Pencarian Manual';
            return false;
        }

        try {
            stopScan();
            abortController = new AbortController();
            const ndef = new window.NDEFReader();

            await ndef.scan({ signal: abortController.signal });
            state.isScanning = true;
            state.sensorStatus = 'MEMINDAI...';
            state.errorMessage = '';

            ndef.onreading = (event) => {
                if (!event.serialNumber) return;

                const normalizedUid = event.serialNumber.trim().toUpperCase();
                const now = Date.now();

                // Cooldown anti double-tap untuk UID yang sama
                if (normalizedUid === lastUid && now - lastReadAt < cooldownMs) {
                    return;
                }

                lastUid = normalizedUid;
                lastReadAt = now;

                if (typeof onTagRead === 'function') {
                    onTagRead(normalizedUid);
                }
            };

            ndef.onreadingerror = () => {
                state.errorMessage = 'Gagal membaca tag NFC. Coba tempelkan ulang gelang lebih dekat.';
            };

            return true;
        } catch (err) {
            state.isScanning = false;
            state.sensorStatus = 'SIAP PINDAI';
            if (err?.name === 'NotAllowedError') {
                state.errorMessage = 'Izin akses NFC ditolak oleh pengguna.';
            } else {
                state.errorMessage = err?.message || 'Gagal mengaktifkan sensor Web NFC.';
            }
            return false;
        }
    };

    state.startScan = startScan;
    state.stopScan = stopScan;

    onUnmounted(() => {
        stopScan();
    });

    return state;
}
