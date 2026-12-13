<style>
    * { box-sizing: border-box; }
    body { margin: 0; background: #e9e4da; font-family: 'Courier New', Courier, monospace; color: #000; }

    /* Bilah atas (tidak ikut tercetak) */
    .bar { background: #2b2118; color: #fff; padding: 10px 16px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px;
           font-family: Arial, Helvetica, sans-serif; font-size: 14px; }
    .bar a { color: #f5e9d6; text-decoration: none; }
    .bar a:hover { text-decoration: underline; }
    .bar .tab { padding: 6px 12px; border-radius: 999px; border: 1px solid #6b5a46; }
    .bar .tab.aktif { background: #c2570c; border-color: #c2570c; color: #fff; }
    .bar select, .bar button { font: inherit; padding: 6px 10px; border-radius: 8px; border: 1px solid #6b5a46; background: #fff; color: #2b2118; }
    .bar button.utama { background: #c2570c; border-color: #c2570c; color: #fff; font-weight: bold; cursor: pointer; }
    .bar .jarak { flex: 1; }
    .bar .sukses { background: #1f7a3d; color: #fff; padding: 4px 10px; border-radius: 8px; font-size: 13px; }
    .petunjuk { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #6b5a46; max-width: 560px; margin: 12px auto 0; padding: 0 16px; text-align: center; }

    /* Kertas */
    .kertas { background: #fff; margin: 12px auto 24px; padding: 2mm; line-height: 1.35; box-shadow: 0 2px 12px rgba(0, 0, 0, .2); }
    .w58 { width: 58mm; font-size: 11px; }
    .w80 { width: 80mm; font-size: 12px; }
    .wa5 { width: 148mm; font-size: 13px; padding: 10mm; }

    .tengah { text-align: center; }
    .tebal { font-weight: bold; }
    .garis { border-top: 1px dashed #000; margin: 6px 0; }
    .garis-tebal { border-top: 2px solid #000; margin: 6px 0; }
    .baris { display: flex; justify-content: space-between; gap: 8px; }
    .baris > span:last-child { text-align: right; }
    .judul { font-size: 1.5em; font-weight: bold; letter-spacing: .5px; }
    .kecil { font-size: .9em; }
    .item-nama { font-weight: bold; margin-top: 3px; }
    .total { font-size: 1.2em; font-weight: bold; }

    /* Struk dapur */
    .kode-besar { font-size: 2em; font-weight: bold; text-align: center; letter-spacing: 1px; margin: 4px 0; }
    .layanan-besar { font-size: 1.5em; font-weight: bold; text-align: center; border: 2px solid #000; padding: 3px; margin: 6px 0; }
    .item-dapur { display: flex; gap: 6px; align-items: flex-start; font-size: 1.35em; font-weight: bold; margin: 5px 0; line-height: 1.2; }
    .item-dapur .qty { min-width: 2.2em; }
    .kotak { flex: none; width: 1em; height: 1em; border: 1.5px solid #000; margin-top: .12em; }
    .catatan-box { border: 2px solid #000; padding: 4px 6px; margin-top: 6px; font-weight: bold; text-transform: uppercase; }

    @media print {
        @page { margin: 0; @if ($lebar === 'a5') size: A5; @endif }
        body { background: #fff; }
        .no-print { display: none !important; }
        .kertas { margin: 0 auto; box-shadow: none; }
    }
</style>
