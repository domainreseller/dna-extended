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


# Domainnameapi.com WHMCS Addon Module

This module allows you to manage all your domain names on WHMCS using the `domainnameapi.com` API. With this module, you can achieve the following features:

* View all your domain names
* Perform bulk synchronization
* Bulk import
* Bulk contact changes
* Bulk NS changes
* Bulk Privacy and Domain lock editing
* Bulk cancellation or approval of incoming and outgoing transfers
* Automatic move of paid renewals from other registrars to Domain Name API
* Balance activity
* Connection and synchronization problems shown at the top of the page

## 📦 Download — always use Releases!

⬇️ **Get the latest tested version here: https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ Do **not** use the green **Code → Download ZIP** button — that downloads the raw development branch. Release packages are versioned, tested and production-ready.

Requirements
------------

* WHMCS 7.0 or above
* PHP 7.4 or above (with enabled Curl extension)
* Activated and configured `domainnameapi` Registrar module.

Installation
------------

1. Upload the downloaded files to your WHMCS directory on your server (should go to the whmcs_directory/modules/Addons/dnaextended folder).
2. Log in to your WHMCS admin panel.
3. Go to Setup > Addon Modules or, before WHMCS 8.0, Setup > Addon Modules section.
4. You will see the DNA Extended Module, activate it, and choose which admin group to grant permissions to in the configurations.

## 🔑 API Credentials — Reseller ID & API Key

The addon uses the credentials configured in the `domainnameapi` registrar module. Enter your Reseller ID (a UUID like `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) into its **Reseller ID** field and your API Key into its **API Key** field.

> 💡 Find your **Reseller ID** and **API Key** in your DomainNameAPI panel under **API Settings**.
> ⚠️ These are **API credentials** — your panel login details will **not** work here.

Setup
-----

1. Select the "Addons" option from the left menu and click on "DNA Extended."
2. Click on "Settings" on the displayed screen.
3. For the system to work, all your domain names need to be synchronized periodically. Configure the Cron settings as shown. (The process of setting up Cron may vary depending on the system requirements. [cPanel Cron Setup](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Plesk Cron Setup](https://www.youtube.com/watch?v=ur1_ua9TMXs))
4. Click the "Cron Manual Run" button to synchronize all your domain names for one time.

Usage
-----

### View and filter all domain names

- Click on the "All domains" tab to see all your domain names.
- You can search and filter them based on their status.
- Click on the checkbox at the top or the relevant button on the left to perform an action.
- Confirm the operation.

### Bulk import of domain names

- Click on the "Import" button to go to the page where you can import your domain names.
- This feature only applies to domain names that have not been transferred to any user on WHMCS.
- On the displayed screen, select the customer that each domain name will be matched with.
- Confirm the operation.

### Synchronize domain names

- When you click the "Synchronize" button, the corresponding domain name will be updated with both the information from the DNA panel and WHMCS. If the domain name doesn't match, it will only be synchronized on DNA.
- Matched domain names will be synchronized on WHMCS with the "Registrar, Expiry Date, and Status" information.

### Bulk change of contact information among domain names

- Select the domain names for which you want to change the contact information.
- Enter the new contact information and select the block you want to be the same as the Registrant.
- Confirm the operation.

### Bulk NS changes among domain names

- Select the domain names for which you want to make NS changes.
- Enter the new NS.
- Confirm the operation.

### Bulk Privacy and Domain Lock changes among domain names

- Select the domain names for which you want to make Privacy and Domain Lock changes.
- Enter the new values.
- Confirm the operation.

### Bulk cancellation or approval of incoming and outgoing transfers

- Select the domain names for which you want to cancel or approve incoming and outgoing transfers.
- Confirm the operation.

### Move domain names to Domain Name API at renewal

When a customer pays the renewal of a domain name held at another registrar, the addon does not renew it there but transfers it to Domain Name API. The transfer extends the domain name by 1 year, so the customer pays for a single renewal. The feature is **off** by default.

1. Open the "Domain Move" tab.
2. Enter the names of the registrar modules to move from, separated by commas.
3. Enter how many days must be left until expiry (15 by default, 0 is allowed) and the extensions.
4. If you like, choose the "Test" mode first; nothing is done, it only writes to the WHMCS activity log.
5. Set the mode to "On" and save.

- Domain names that **do not meet the criteria** are renewed at the old registrar as usual, and the reason is listed. `.tr` extensions, multi-year renewals and registrations newer than 60 days are not moved.
- **If there is a problem**, the domain name is not renewed on its own but waits for your decision. From the list you can try the move again, renew at the old registrar or close the record. Check the waiting domain names before they expire.

> ⚠️ The WHMCS cron must be running. The transfer fee is charged to your Domain Name API balance.

#### How does the transfer work?

1. **The customer pays the renewal.** The addon steps in and **no** renewal request is sent to the old registrar. The domain name is queued and its expiry date does not change.
2. **It is prepared at the old registrar.** When the WHMCS cron runs, the transfer lock is removed, privacy (if any) is turned off and the transfer code (EPP) is requested.
3. **The transfer starts.** If the code is valid, the transfer is started at Domain Name API. In WHMCS the registrar becomes `domainnameapi` and the status `Pending Transfer`.
4. **The transfer is followed.** Its status is checked about every 6 hours. It can take a few days because of the old registrar's approval period.
5. **The transfer completes.** The status becomes `Active`, the expiry date is taken from Domain Name API (extended by 1 year), and the lock, and privacy if it was on before, are turned on again.

**Example:**

| Stage | Registrar | Expiry date |
|---|---|---|
| Before the renewal is paid | old registrar | 2027-01-07 |
| Paid, queued | old registrar | 2027-01-07 |
| Transfer in progress | domainnameapi | 2027-01-07 |
| Completed | domainnameapi | **2028-01-07** |

- **If the transfer code cannot be obtained** or is not valid, you can enter it yourself in the list.
- **If the transfer does not start or is cancelled**, the domain name goes back to its old registrar in WHMCS, is locked again, you are notified and it waits for your decision.
- Domain names that use the old registrar's own nameservers are not moved, to avoid an outage, and are left to your decision. The addon recognises them by itself only if they contain the module name; enter any others in the "Do not move domains whose nameserver contains" setting.

### Balance activity

- The "Balance & Payments" tab shows your balance and the latest movements, 10 per page.

### Problem band

- If Domain Name API cannot be reached, your IP address is not allowed, the domain list cannot be refreshed or a move is waiting for your decision, the top of the page shows the reason and what to do.
