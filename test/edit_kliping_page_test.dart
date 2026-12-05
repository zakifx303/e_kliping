import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:flutter_application_1/pages/edit_kliping_page.dart';

void main() {
  testWidgets('sentiment dropdown handles an unknown saved value', (
    tester,
  ) async {
    await tester.pumpWidget(
      const MaterialApp(
        home: EditKlipingPage(dataAwal: {'id': 1, 'sentimen': ''}),
      ),
    );

    await tester.tap(find.textContaining('Sentimen :'));
    await tester.pumpAndSettle();

    expect(tester.takeException(), isNull);
    expect(find.text('Netral'), findsOneWidget);

    await tester.tap(find.byType(DropdownButton<String>));
    await tester.pumpAndSettle();
    await tester.tap(find.text('Negatif').last);
    await tester.pumpAndSettle();
    await tester.tap(find.text('Simpan'));
    await tester.pumpAndSettle();

    expect(find.text('Sentimen : Negatif'), findsOneWidget);
  });
}
