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



Domainnameapi.com WHMCS Add-on Module
====================================

Deze module stelt u in staat om al uw domeinnamen in WHMCS te beheren met behulp van de `domainnameapi.com` API. Met deze module kunt u de volgende functies gebruiken:

* Weergave van al uw domeinnamen
* Bulk-synchronisatie
* Bulk-importeren
* Bulk-contactwijzigingen
* Bulk-NS-wijzigingen
* Bulk-privacy- en domeinvergrendeling bewerken
* Bulk-annulering of bevestiging van inkomende en uitgaande transfers
* Betaalde verlengingen automatisch van andere registrars naar Domain Name API verhuizen
* Saldomutaties bekijken
* Verbindings- en synchronisatieproblemen bovenaan de pagina tonen

## 📦 Download — gebruik altijd de Releases!

⬇️ **Download hier de nieuwste geteste versie: https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ Gebruik **niet** de groene knop **Code → Download ZIP** — daarmee downloadt u de ruwe ontwikkelbranch. Release-pakketten zijn geversioneerd, getest en klaar voor productie.

Vereisten
---------

* WHMCS 7.0 of hoger
* PHP 7.4 of hoger (met actieve Curl-extensie)
* Geactiveerde en geconfigureerde domainnameapi-registrarmodule

Installatie
----------

1. Upload de gedownloade bestanden naar de WHMCS-map van uw server. (Het moet zich bevinden in de map `whmcs_directory/modules/Addons/dnaextended`)
2. Log in op het beheerderspaneel van WHMCS.
3. Ga naar Instellingen > Add-on Modules of voor WHMCS 8.0 en eerder naar Setup > Add-on Modules.
4. U ziet de DNA Extended-module, activeer deze en selecteer welke beheerdersgroep de rechten moet hebben in de configuraties.

## 🔑 API-inloggegevens — Reseller ID en API Key

De addon gebruikt de inloggegevens die in de registrarmodule `domainnameapi` zijn ingesteld. Voer daar uw Reseller ID (een UUID zoals `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) in het veld **Reseller ID** in en uw API Key in het veld **API Key**.

> 💡 U vindt uw **Reseller ID** en **API Key** in uw DomainNameAPI-paneel onder **API-instellingen**.
> ⚠️ Dit zijn **API-inloggegevens** — de gegevens waarmee u in het paneel inlogt, werken hier **niet**.

Configuratie
------------

1. Selecteer de optie "Addons" in het linkermenu en klik op "DNA Extended".
2. Klik op "Settings" op het volgende scherm.
3. Om het systeem goed te laten werken, moeten al uw domeinnamen regelmatig worden gesynchroniseerd. Stel de Cron-taken in zoals getoond. (Afhankelijk van uw systeem kunnen de instellingen voor Cron variëren. [Cron-instellingen voor cPanel](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Cron-instellingen voor Plesk](https://www.youtube.com/watch?v=ur1_ua9TMXs))
4. Klik op "Cron Manual Run" om al uw domeinnamen eenmalig te synchroniseren.

Gebruik
------

### Weergave en filteren van alle domeinnamen

- Klik op de knop "All domains" om al uw domeinnamen te bekijken.
- U kunt zoeken en filteren op basis van hun status.
- Klik op het selectievakje bovenaan om een actie te selecteren of klik op de bijbehorende knop aan de linkerkant.
- Bevestig de actie.

### Bulk-import van domeinnamen

- Klik op de knop "Import" om naar de pagina te gaan waar u uw domeinnamen kunt importeren.
- Deze functie is alleen beschikbaar voor domeinnamen in WHMCS die nog niet aan een gebruiker zijn toegewezen.
- Selecteer de bijbehorende klant voor elke domeinnaam.
- Bevestig de actie.

### Synchronisatie tussen domeinnamen

- Wanneer u op de knop "Synchronisatie" klikt, worden de bijbehorende domeinnaam en de informatie in zowel het DNA-paneel als WHMCS bijgewerkt. Als de domeinnaam niet overeenkomt, wordt deze alleen gesynchroniseerd in DNA.
- Overeenkomende domeinnamen worden gesynchroniseerd met de informatie "Registrar, Vervaldatum en Status" in WHMCS.

### Bulk-contactwijzigingen voor domeinnamen

- Selecteer de domeinnamen waarvoor u de contactgegevens wilt wijzigen.
- Voer de contactgegevens in en selecteer de optie "Hetzelfde als registrant" indien gewenst.
- Bevestig de actie.

### Bulk-NS-wijzigingen voor domeinnamen

- Selecteer de domeinnamen waarvoor u de nameservers (NS) wilt wijzigen.
- Voer de nieuwe nameservers in.
- Bevestig de actie.

### Bulk-privacy- en domeinvergrendelingsbewerkingen

- Selecteer de domeinnamen waarvoor u wijzigingen wilt aanbrengen in privacy en domeinvergrendeling.
- Voer de nieuwe waarden in.
- Bevestig de actie.

### Bevestiging of annulering van inkomende en uitgaande transfers voor domeinnamen

- Selecteer de domeinnamen waarvoor u inkomende en uitgaande transfers wilt bevestigen of annuleren.
- Bevestig de actie.

### Domeinnamen bij verlenging naar Domain Name API verhuizen

Als een klant de verlenging betaalt van een domeinnaam bij een andere registrar, verlengt de addon die daar niet maar verhuist hem naar Domain Name API. De verhuizing verlengt de domeinnaam met 1 jaar, dus de klant betaalt één verlenging. De functie staat standaard **uit**.

1. Open het tabblad "Domain Move".
2. Vul de namen in van de registrarmodules waarvan verhuisd moet worden, gescheiden door komma's.
3. Vul in hoeveel dagen er minimaal tot de vervaldatum over moeten zijn (standaard 15, 0 mag ook) en de extensies.
4. Kies desgewenst eerst de modus "Test"; er wordt niets uitgevoerd, alleen in het activiteitenlogboek van WHMCS geschreven.
5. Zet de modus op "On" en sla op.

- Domeinnamen die **niet aan de criteria voldoen**, worden gewoon bij de oude registrar verlengd; de reden staat in de lijst. `.tr`-extensies, verlengingen voor meerdere jaren en registraties jonger dan 60 dagen worden niet verhuisd.
- **Bij een probleem** wordt de domeinnaam niet vanzelf verlengd, maar wacht hij op uw beslissing. In de lijst kunt u de verhuizing opnieuw proberen, bij de oude registrar verlengen of de regel sluiten. Controleer wachtende domeinnamen vóór de vervaldatum.

> ⚠️ De WHMCS-cron moet draaien. De verhuiskosten worden van uw Domain Name API-saldo afgeschreven.

#### Hoe werkt de verhuizing?

1. **De klant betaalt de verlenging.** De addon grijpt in en er wordt **geen** verlenging naar de oude registrar gestuurd. De domeinnaam komt in de wachtrij en de vervaldatum verandert niet.
2. **Voorbereiding bij de oude registrar.** Als de WHMCS-cron draait, wordt de verhuisvergrendeling opgeheven, privacy (indien actief) uitgeschakeld en de verhuiscode (EPP) opgevraagd.
3. **De verhuizing start.** Is de code geldig, dan start de verhuizing bij Domain Name API. In WHMCS wordt de registrar `domainnameapi` en de status `Pending Transfer`.
4. **De verhuizing wordt gevolgd.** De status wordt ongeveer elke 6 uur gecontroleerd. Door de goedkeuringstermijn van de oude registrar kan het enkele dagen duren.
5. **De verhuizing is klaar.** De status wordt `Active`, de vervaldatum komt van Domain Name API (1 jaar verlengd) en de vergrendeling, en privacy als die aan stond, gaan weer aan.

**Voorbeeld:**

| Fase | Registrar | Vervaldatum |
|---|---|---|
| Vóór de betaling | oude registrar | 07-01-2027 |
| Betaald, in de wachtrij | oude registrar | 07-01-2027 |
| Verhuizing loopt | domainnameapi | 07-01-2027 |
| Klaar | domainnameapi | **07-01-2028** |

- **Als de verhuiscode niet beschikbaar** of ongeldig is, kunt u die zelf in de lijst invullen.
- **Als de verhuizing niet start of wordt geannuleerd**, gaat de domeinnaam in WHMCS terug naar de oude registrar, wordt hij weer vergrendeld, krijgt u bericht en wacht hij op uw beslissing.
- Domeinnamen met de eigen nameservers van de oude registrar worden niet verhuisd om een storing te voorkomen; de beslissing is aan u. De addon herkent ze alleen zelf als ze de modulenaam bevatten; vul andere in bij de instelling "Do not move domains whose nameserver contains".

### Saldomutaties

- Het tabblad voor saldo en betalingen toont uw saldo en de laatste mutaties, 10 per pagina.

### Probleembalk

- Als Domain Name API onbereikbaar is, uw IP-adres niet is toegestaan, de domeinlijst niet kan worden vernieuwd of een verhuizing op uw beslissing wacht, staan bovenaan de pagina de reden en wat u moet doen.
