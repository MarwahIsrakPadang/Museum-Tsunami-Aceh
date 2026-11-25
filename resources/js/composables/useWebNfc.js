import { ref, onUnmounted } from 'vue';

export function useWebNfc() {
    const isSecure = typeof window !== 'undefined' ? window.isSecureContext : false;
    const isSupported = typeof window !== 'undefined' && 'NDEFReader' in window && isSecure;

    const isScanning = ref(false);
    const sensorStatus = ref(isSupported ? 'SIAP PINDAI' : 'TIDAK TERSEDIA');
    const errorMessage = ref(
        isSupported
            ? ''
            : 'Browser/Perangkat Tidak Mendukung Web NFC - Gunakan Pencarian Manual'
    );

    let abortController = null;

    const startScan = async (onTagRead) => {
        if (!isSupported) {
            sensorStatus.value = 'TIDAK TERSEDIA';
            errorMessage.value =
                'Browser/Perangkat Tidak Mendukung Web NFC - Gunakan Pencarian Manual';
            return false;
        }

        try {
            stopScan();
            abortController = new AbortController();
            const ndef = new window.NDEFReader();

            await ndef.scan({ signal: abortController.signal });
            isScanning.value = true;
            sensorStatus.value = 'MEMINDAI...';
            errorMessage.value = '';

            ndef.onreading = (event) => {
                if (event.serialNumber) {
                    const normalizedUid = event.serialNumber.trim().toUpperCase();
                    if (typeof onTagRead === 'function') {
                        onTagRead(normalizedUid);
                    }
                }
            };

            ndef.onreadingerror = () => {
                errorMessage.value = 'Gagal membaca tag NFC. Coba tempelkan ulang gelang lebih dekat.';
            };

            return true;
        } catch (err) {
            isScanning.value = false;
            sensorStatus.value = 'SIAP PINDAI';
            if (err?.name === 'NotAllowedError') {
                errorMessage.value = 'Izin akses NFC ditolak oleh pengguna.';
            } else {
                errorMessage.value = err?.message || 'Gagal mengaktifkan sensor Web NFC.';
            }
            return false;
        }
    };

    const stopScan = () => {
        if (abortController) {
            abortController.abort();
            abortController = null;
        }
        isScanning.value = false;
        if (isSupported) {
            sensorStatus.value = 'SIAP PINDAI';
        }
    };

    onUnmounted(() => {
        stopScan();
    });

    return {
        isSupported,
        isSecure,
        isScanning,
        sensorStatus,
        errorMessage,
        startScan,
        stopScan,
    };
}
