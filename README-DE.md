<div align="center">  
  <a href="README.md"   >   TR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/TR.png" alt="TR" height="20" /></a>  
  <a href="README-EN.md"> | EN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/US.png" alt="EN" height="20" /></a>  
  <a href="README-CN.md"> | CN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/CN.png" alt="CN" height="20" /></a>  
  <a href="README-AZ.md"> | AZ <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/AZ.png" alt="AZ" height="20" /></a>  
  <a href="README-DE.md"> | DE <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/DE.png" alt="DE" height="20" /></a>  
  <a href="README-FR.md"> | FR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/FR.png" alt="FR" height="20" /></a>  
  <a href="README-AR.md"> | SA <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/SA.png" alt="AR" height="20" /></a>  
  <a href="README-NL.md"> | NL <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/NL.png" alt="NL" height="20" /></a>  
</div>




# Domainnameapi.com WHMCS Addon Modul

Dieses Modul ermöglicht die Verwaltung aller Domainnamen in WHMCS unter Verwendung der `domainnameapi.com` API. Mit diesem Modul können Sie folgende Funktionen nutzen:

* Anzeige aller Ihrer Domainnamen
* Massensynchronisation
* Massenimport
* Massenänderungen der Kontaktinformationen durchführen
* Massen-NS-Änderungen durchführen
* Massenbearbeitung von Privatsphäre und Domain-Sperre
* Massenweise Genehmigung oder Ablehnung eingehender und ausgehender Transfers
* Automatischer Umzug bezahlter Verlängerungen von anderen Registraren zu Domain Name API
* Kontobewegungen anzeigen
* Verbindungs- und Synchronisierungsprobleme oben auf der Seite anzeigen

## 📦 Download — immer die Releases verwenden!

⬇️ **Die neueste getestete Version finden Sie hier: https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ Verwenden Sie **nicht** den grünen Button **Code → Download ZIP** — damit laden Sie den rohen Entwicklungszweig herunter. Release-Pakete sind versioniert, getestet und produktionsbereit.

Anforderungen
-------------

* WHMCS 7.0 oder höher
* PHP 7.4 oder höher (Aktivierte Curl-Erweiterung erforderlich)
* Aktiviertes und konfiguriertes domainnameapi Registrar-Modul.

Installation
------------

1. Laden Sie die heruntergeladenen Dateien in das Stammverzeichnis Ihres WHMCS-Servers hoch. (Sie sollten in den Ordner whmcs_verzeichnis/modules/Addons/dnaextended gelangen.)
2. Melden Sie sich beim WHMCS-Administrationsbereich an.
3. Navigieren Sie zu Setup > Addon Modules (oder Setup > Eklenti Modülleri vor WHMCS 8.0).
4. Sie sehen das DNA Extended-Modul. Aktivieren Sie es und wählen Sie die Administratorgruppe aus, der Sie Berechtigungen erteilen möchten.

## 🔑 API-Zugangsdaten — Reseller ID und API Key

Das Addon verwendet die im Registrar-Modul `domainnameapi` hinterlegten Zugangsdaten. Tragen Sie dort Ihre Reseller ID (eine UUID im Format `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) in das Feld **Reseller ID** und Ihren API Key in das Feld **API Key** ein.

> 💡 Ihre **Reseller ID** und Ihren **API Key** finden Sie in Ihrem DomainNameAPI-Panel unter **API-Einstellungen**.
> ⚠️ Dies sind **API-Zugangsdaten** — Ihre Panel-Anmeldedaten funktionieren hier **nicht**.

Konfigurationen
---------------

1. Wählen Sie in der linken Menüleiste die Option "Addons" und klicken Sie auf "DNA Extended".
2. Klicken Sie auf "Einstellungen".
3. Für den reibungslosen Betrieb des Systems müssen alle Ihre Domainnamen regelmäßig synchronisiert werden. Konfigurieren Sie dazu die Cron-Einstellungen wie angezeigt. (Die Konfiguration des Cron-Jobs kann je nach Systemanforderungen variieren. [cPanel Cron-Einstellungen](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Plesk Cron-Einstellungen](https://www.youtube.com/watch?v=ur1_ua9TMXs))
4. Klicken Sie auf "Cron Manual Run", um alle Ihre Domainnamen einmalig zu synchronisieren.

Verwendung
----------

### Anzeige und Filterung aller Domainnamen

- Klicken Sie auf die Schaltfläche "Alle Domains", um alle Ihre Domainnamen anzuzeigen.
- Sie können nach ihnen suchen und nach Status filtern.
- Klicken Sie auf das Kontrollkästchen oben, um eine Aktion auszuwählen, oder klicken Sie auf den entsprechenden Button links.
- Bestätigen Sie die Aktion.

### Massenimport von Domainnamen

- Klicken Sie auf die Schaltfläche "Import", um zur Seite zu gelangen, auf der Sie Ihre Domainnamen importieren können.
- Diese Funktion wird nur für Domainnamen in WHMCS angezeigt, die noch nicht an einen Benutzer übertragen wurden.
- Wählen Sie auf der angezeigten Seite den entsprechenden Kunden aus, dem jeder Domainname zugeordnet werden soll.
- Bestätigen Sie die Aktion.

### Synchronisierung zwischen Domainnamen

- Wenn Sie auf die Schaltfläche "Synchronisieren" klicken, werden die Informationen des entsprechenden Domainnamens sowohl in der DNA-Panel als auch in WHMCS aktualisiert. Wenn der Domainname nicht übereinstimmt, wird nur die Synchronisierung in DNA durchgeführt.
- Übereinstimmende Domainnamen werden mit den Informationen "Registrar, Ablaufdatum und Status" in WHMCS synchronisiert.

### Massenänderung der Kontaktinformationen von Domainnamen

- Wählen Sie die Domainnamen aus, für die Sie die Kontaktinformationen ändern möchten.
- Geben Sie die neuen Kontaktinformationen ein und wählen Sie den Block aus, der mit dem Registranten übereinstimmen soll.
- Bestätigen Sie die Aktion.

### Massen-NS-Änderungen von Domainnamen

- Wählen Sie die Domainnamen aus, für die Sie die NS-Änderungen vornehmen möchten.
- Geben Sie die neuen NS-Server ein.
- Bestätigen Sie die Aktion.

### Massenbearbeitung von Privatsphäre und Domain-Sperre

- Wählen Sie die Domainnamen aus, für die Sie Änderungen an der Privatsphäre und Domain-Sperre vornehmen möchten.
- Geben Sie die neuen Werte ein.
- Bestätigen Sie die Aktion.

### Genehmigung oder Ablehnung von eingehenden und ausgehenden Transfers von Domainnamen

- Wählen Sie die Domainnamen aus, für die Sie eingehende und ausgehende Transfers genehmigen oder ablehnen möchten.
- Bestätigen Sie die Aktion.

### Domainnamen bei der Verlängerung zu Domain Name API umziehen

Bezahlt ein Kunde die Verlängerung eines Domainnamens bei einem anderen Registrar, verlängert das Addon ihn nicht dort, sondern transferiert ihn zu Domain Name API. Der Transfer verlängert den Domainnamen um 1 Jahr, der Kunde zahlt also nur eine Verlängerung. Die Funktion ist standardmäßig **ausgeschaltet**.

1. Öffnen Sie den Tab "Domain Move".
2. Geben Sie die Namen der Registrar-Module, von denen umgezogen werden soll, durch Kommas getrennt ein.
3. Geben Sie ein, wie viele Tage bis zum Ablauf mindestens übrig sein müssen (Standard 15, 0 ist möglich), sowie die Endungen.
4. Wählen Sie bei Bedarf zuerst den Modus "Test"; es wird nichts ausgeführt, nur in das WHMCS-Aktivitätsprotokoll geschrieben.
5. Stellen Sie den Modus auf "On" und speichern Sie.

- Domainnamen, die **die Kriterien nicht erfüllen**, werden wie gewohnt beim alten Registrar verlängert; der Grund steht in der Liste. `.tr`-Endungen, mehrjährige Verlängerungen und Registrierungen, die jünger als 60 Tage sind, werden nicht umgezogen.
- **Bei einem Problem** wird der Domainname nicht automatisch verlängert, sondern wartet auf Ihre Entscheidung. In der Liste können Sie den Umzug erneut versuchen, beim alten Registrar verlängern oder den Eintrag schließen. Prüfen Sie wartende Domainnamen vor dem Ablaufdatum.

> ⚠️ Der WHMCS-Cron muss laufen. Die Transfergebühr wird von Ihrem Domain Name API-Guthaben abgebucht.

#### Wie funktioniert der Transfer?

1. **Der Kunde bezahlt die Verlängerung.** Das Addon greift ein, an den alten Registrar wird **keine** Verlängerung gesendet. Der Domainname kommt in die Warteschlange, sein Ablaufdatum ändert sich nicht.
2. **Vorbereitung beim alten Registrar.** Wenn der WHMCS-Cron läuft, wird die Transfersperre aufgehoben, der Datenschutz (falls aktiv) ausgeschaltet und der Transfercode (EPP) angefordert.
3. **Der Transfer startet.** Ist der Code gültig, wird der Transfer bei Domain Name API gestartet. In WHMCS wird der Registrar zu `domainnameapi` und der Status zu `Pending Transfer`.
4. **Der Transfer wird verfolgt.** Der Status wird etwa alle 6 Stunden geprüft. Wegen der Freigabefrist des alten Registrars kann der Transfer einige Tage dauern.
5. **Der Transfer ist abgeschlossen.** Der Status wird `Active`, das Ablaufdatum wird von Domain Name API übernommen (um 1 Jahr verlängert), Sperre und zuvor aktiver Datenschutz werden wieder eingeschaltet.

**Beispiel:**

| Phase | Registrar | Ablaufdatum |
|---|---|---|
| Vor der Bezahlung | alter Registrar | 07.01.2027 |
| Bezahlt, in der Warteschlange | alter Registrar | 07.01.2027 |
| Transfer läuft | domainnameapi | 07.01.2027 |
| Abgeschlossen | domainnameapi | **07.01.2028** |

- **Wenn der Transfercode nicht abrufbar** oder ungültig ist, können Sie ihn in der Liste selbst eingeben.
- **Wenn der Transfer nicht startet oder abgebrochen wird**, kehrt der Domainname in WHMCS zum alten Registrar zurück, wird wieder gesperrt, Sie werden benachrichtigt und er wartet auf Ihre Entscheidung.
- Domainnamen mit den eigenen Nameservern des alten Registrars werden nicht umgezogen, um Ausfälle zu vermeiden; sie bleiben Ihrer Entscheidung überlassen. Das Addon erkennt sie nur dann selbst, wenn sie den Modulnamen enthalten; tragen Sie andere in die Einstellung "Do not move domains whose nameserver contains" ein.

### Kontobewegungen

- Der Tab für Guthaben und Zahlungen zeigt Ihr Guthaben und die letzten Bewegungen, 10 pro Seite.

### Problemhinweis

- Wenn Domain Name API nicht erreichbar ist, Ihre IP-Adresse nicht freigegeben ist, die Domainliste nicht aktualisiert werden kann oder ein Umzug auf Ihre Entscheidung wartet, stehen oben auf der Seite der Grund und die nötigen Schritte.
