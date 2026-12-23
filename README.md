# Viispluss Paigaldus, koduleht

Valmis staatiline leht: HTML, CSS, JavaScript ja pildid. Ehitamist ega lisaprogramme vaja ei ole.

Eelvaade: https://mariannliimal.github.io/viispluss/

## Failid

| Fail | Sisu |
|---|---|
| `index.html` | Tekstid, lehe ülesehitus ja skriptid |
| `toon.css`, `stiil.css` | Värvid, kiri, nupud ja paigutus |
| `images/` | Fotod |
| `logo.svg` | Logo |
| `Epilogue-Regular.woff`, `Epilogue-Regular.woff2` | Kirjafailid |

Kausta `viisplus/` ei ole lehe tööks vaja, see on varasem versioon.

## Oma domeeniga ühendamine

### A. Oma veebimajutusse (soovitatav)

Domeen viisplusspaigaldus.ee on Zone.ee-s.

1. Vajuta siin lehel rohelist nuppu **Code** ja vali **Download ZIP**.
2. Paki fail lahti.
3. Tee veebimajutuses praegusest lehest varukoopia.
4. Laadi tabelis nimetatud failid ja kaust `images` veebimajutuse juurkausta (Zone'is tavaliselt `htdocs`). `index.html` peab olema otse juurkaustas.
5. Ava viisplusspaigaldus.ee ja kontrolli.

Nii ei ole vaja DNS-kirjeid muuta ja e-post töötab edasi nagu enne.

### B. GitHub Pagesi kaudu

1. Tee GitHubi konto ja vajuta siin lehel **Fork**, siis on sul lehest oma koopia.
2. Oma koopias ava **Settings → Pages**, vali haru `main` ja kaust `/ (root)`.
3. Kirjuta väljale **Custom domain** oma domeen.
4. Domeeni DNS-is suuna A-kirjed aadressidele 185.199.108.153, 185.199.109.153, 185.199.110.153 ja 185.199.111.153 ning `www` CNAME aadressile `SINU-KASUTAJANIMI.github.io`.
5. Kui sertifikaat on valmis, lülita sisse **Enforce HTTPS**.

**Ära muuda MX-kirjeid**, muidu lakkab e-post töötamast.

## Päringuvorm

Praegu avab vorm külastaja meiliprogrammi valmis kirjaga ja failid lisab ta kirjale ise.

Et päring ja failid läheksid otse teele, on vaja serveris saatmisskripti või vormiteenust. Selle aadress käib failis `index.html` vormi atribuuti `data-saatmine`. Vorm saadab sinna väljad `pind`, `laius`, `korgus`, `kirjeldus`, `kontakt` ja failid nimega `failid[]` (POST, multipart/form-data).
