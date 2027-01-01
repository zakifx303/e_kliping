import 'dart:io';
import 'package:flutter/foundation.dart';
import 'package:image/image.dart' as img;

Future<File> kecilkanGambar(File asli) => compute(_proses, asli.path);

File _proses(String path) {
  final gambar = img.decodeImage(File(path).readAsBytesSync());
  if (gambar == null) return File(path);

  var hasil = img.bakeOrientation(gambar);
  if (hasil.width > 1280 || hasil.height > 1280) {
    hasil = hasil.width >= hasil.height
        ? img.copyResize(hasil, width: 1280)
        : img.copyResize(hasil, height: 1280);
  }

  final tujuan = File(
    '${Directory.systemTemp.path}/kliping_${DateTime.now().millisecondsSinceEpoch}.jpg',
  );
  tujuan.writeAsBytesSync(img.encodeJpg(hasil, quality: 80));
  return tujuan;
}