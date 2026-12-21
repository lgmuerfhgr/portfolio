# Portfolio Lou Gmür

Interaktive Medien 5 an der Fachhochschule Graubünden (HS26)
- **Umsetzung:** Lou Gmür (Einzelarbeit)
- **Website:** https://lougmuer.ch
- **Repository:** https://github.com/lgmuerfhgr/portfolio

## Kurzbeschreibung des Projekts
Auf meiner Portfolio-Website zeige ich Arbeiten aus zwei Bereichen, die mich beide begeistern: Brand Experience und Multimedia Projects. Dafür habe ich ein eigenes WordPress-Theme umgesetzt, das auf dem Starter-Theme von Lea aus dem Unterricht aufbaut.

Im Zentrum stehen die Bilder. Sie erscheinen zuerst schwarzweiss und werden farbig, sobald man mit der Maus darüberfährt. Beim Scrollen bewegen sich die Galerien mit: bei «About me» vertikal, bei den Projekten horizontal. Auf dem Handy lassen sich die Galerien wischen, und das Projekt in der Bildschirmmitte wird automatisch farbig.

Jedes Projekt hat eine eigene Seite mit Text, Kompetenzen, Bildern und weiterführenden Links. Bei Bedarf kommen Videos, Instagram-Beiträge oder PDFs dazu.

## Umsetzung
Grundlage für das Theme waren mein Design aus Figma und ein CMS-Konzept. Darin habe ich festgelegt, welche Inhaltstypen, Felder, Module und Menüs die Website braucht.
- **Projekte** sind ein eigener Inhaltstyp (Custom Post Type) mit Kategorien. Alle Projekte haben dieselben Felder.
- **Die Startseite** ist ein Modulbaukasten. Die Module Hero, Galerie About, Übersicht Projekte, Kontakt und Informationen lassen sich im Backend frei anordnen.
- **Kontaktangaben** werden zentral unter «Globales» gepflegt.
- **Die Animationen** sind mit eigenem JavaScript umgesetzt.

### Was sich im Verlauf des Programmierens verändert hat
**Ein Inhaltstyp statt zwei:**
In einer ersten Fassung waren «Projekt» und «Brand Experience» zwei getrennte Inhaltstypen. Weil beide gleich aufgebaut sind, gibt es jetzt nur noch «Projekt», und die Kategorie bestimmt, in welcher Galerie ein Projekt erscheint. So bin ich flexibler in der Handhabung, und das Backend lässt sich einfacher pflegen.

**Ein Bild statt zwei:**
Am Anfang dachte ich, es wäre besser und schöner, wenn ich für jedes Projekt das schwarzweisse und das farbige Bild einzeln hochladen kann. Ich merkte aber schnell, dass das sehr viel Aufwand ist und dass es mit der CSS-Funktion genauso gut aussieht. Deshalb habe ich mich entschieden, die Bilder nur noch in Farbe hochzuladen.

**Projektinhalte:**
Zu Beginn gab es pro Projekt nur eine Beschreibung und keine Unterseite. Ich merkte aber schnell, dass ich mit so wenig Text nicht die Aussagen treffen kann, die ich möchte. Deshalb habe ich mich entschieden, doch noch eine Unterseite pro Projekt zu programmieren. Dort kann ich die Projekte besser beschreiben und meine Kompetenzen und weiterführende Links sauber darstellen.

**Galerien:**
In die Galerien investierte ich besonders viel Zeit. Ich war lange nicht zufrieden und wusste nicht recht, wie ich sie umsetzen soll. Mit Hilfe der KI versuchte ich dann einen ersten Wurf. Es war ein langes Hin und Her: Wo brauche ich Galerien, wo reicht ein einzelnes Bild? Beim Programmieren kam die Herausforderung dazu, dass die Galerien beim Scrollen zuerst einfach mitliefen und die Projekte so gar nicht richtig sichtbar waren. Jetzt bleibt der Bereich stehen, bis alle Bilder durchgelaufen sind.

**Medien:**
Da die Projektseite erst im Verlauf des Projekts entstanden ist, wusste ich anfangs noch nicht recht, was ich für die einzelnen Projekte brauche. Das kostete zusätzliche Zeit. Zuerst dachte ich, ich würde alles nur in den Galerien darstellen. Ich bemerkte aber schnell, dass das nicht ausreicht. Deshalb kamen nach und nach die Optionen dazu, pro Projekt auch PDFs, Filme und Instagram-Beiträge einzubinden.

## Learnings
**Zuerst das Konzept, dann der Code:**
Das CMS-Konzept hat mir geholfen, die Website in Bausteine zu zerlegen. Ich musste mir überlegen, welche Inhalte immer gleich aufgebaut sind und welche frei kombinierbar sein sollen. Zusammen mit Leas Videos habe ich dadurch beim Programmieren besser verstanden, wie ich die Website aufbauen kann. Im Verlauf des Projekts merkte ich aber, dass mein ursprüngliches Konzept nicht ganz ausreicht, um mein Ziel mit dieser Website zu erreichen. Darauf musste ich reagieren, was mich mehrmals vor Herausforderungen stellte und zusätzliche Zeit kostete.

**Ein Theme besteht aus vielen Teilen, die zusammenspielen:**
Für mich war das das spannendste IM-Modul im ganzen Studium. Durch meine Arbeit kannte ich WordPress bereits gut. Durch das Programmieren eines eigenen Themes verstehe ich die Zusammenhänge nun deutlich besser. Es war spannend zu sehen, wie ein Theme aufgebaut ist und wie Backend und Frontend zusammenspielen.

**Einfacher ist oft besser:**
Ein Inhaltstyp statt zwei, ein Bild statt zwei: Mehrere Lösungen konnte ich im Verlauf des Projekts vereinfachen, auch weil mein Verständnis während des Prozesses gewachsen ist. Der Code und das Backend wurden dadurch übersichtlicher und strukturierter.

**Auf echten Geräten testen:**
Einige Fehler waren an meinem Computer gar nicht sichtbar. Erst auf dem iPhone oder in einem anderen Browser fielen sie mir auf. Es lohnt sich also definitiv, auf mehreren unterschiedlichen Geräten zu testen.


## Schwierigkeiten
Das Projekt wuchs während der Umsetzung: Mein ursprüngliches Konzept war kleiner als das, was am Ende entstanden ist. Unterseiten, Videos, Instagram-Beiträge und PDFs kamen erst nach und nach dazu. Mit jeder neuen Idee musste ich an mehreren Orten gleichzeitig etwas anpassen: bei den Feldern im Backend, beim Laden der Daten, im Template und beim Styling. Dabei den Überblick zu behalten und fortlaufend Entscheidungen zu treffen, war nicht immer einfach und kostete mehr Zeit, als ich eingeplant hatte.

Galerien: Die Galerien waren für mich der schwierigste Teil. Zuerst musste ich herausfinden, wo es überhaupt eine Galerie braucht und wie sie sich verhalten soll. Danach kam die technische Umsetzung: Am Desktop soll der Bereich stehen bleiben, bis alle Bilder durchgelaufen sind, auf dem Handy sollen sich die Galerien wischen lassen. Bis beides so funktionierte, wie ich es mir vorgestellt hatte, brauchte es viele Anläufe.

Verknüpfung aller Tools: Visual Studio Code, SFTP, Hostpoint, GitHub und WordPress müssen zusammenspielen. Eine Änderung auf GitHub ist nicht automatisch überall, und eine Datei auf dem Server liegt nicht automatisch auf GitHub. So fehlten bei mir auf dem Server plötzlich die Schriftdateien und auf GitHub Teile des Themes. Ich musste beide Stände miteinander abgleichen und vervollständigen. Beim Einrichten landete zudem die Datei mit meinen FTP-Zugangsdaten im Repository. Ich bemerkte es zum Glück und konnte so das Passwort abändern, die alte Datei aus dem Verlauf entfernt und die neue ins`.gitignore` eingetragen.

## Ressourcen
- [Starter-Theme und Anleitungen aus dem IM5-Unterricht](https://github.com/Interaktive-Medien/im5_hs26_wordpresskurs_startertheme) und Videos von Lea Moser
- [WordPress Developer Resources](https://developer.wordpress.org)
- [Dokumentation von Carbon Fields](https://docs.carbonfields.net)
- Figma, Visual Studio Code, GitHub Desktop, UpdraftPlus
- Schriften Marcellus und Mulish (Google Fonts), Pfeile aus der Schrift Inter

### KI-Einsatz
Ich habe Claude (Anthropic) in unterschiedlichen Phasen eingesetzt:
- bei der Programmierung des Themes für die Teile, die über Leas Videos hinausgehen, zum Beispiel die Galerien
- bei der Fehlersuche und bei Korrekturen am Code
