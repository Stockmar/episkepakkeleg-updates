Game Facts – Joomla 6.1
Version 1.0.5

Nyt i denne version:
- Hvis feltet "Værdi" er tomt, bliver feltet "Tekst" centreret ved siden af ikonet.
- Hvis "Værdi" er udfyldt, vises layoutet som før:
  Værdi øverst og Tekst nedenunder.
- 3 elementer pr. kolonne.
- Element 4 starter ny kolonne.

Installér ZIP-filen oven på den eksisterende version via:
System → Install → Extensions


Version 1.0.6:
- Alle Game Facts-items får nu den vandrette separator.
- Selector er ændret fra:
  .mod-gamefacts__item:not(:nth-child(3n)):not(:last-child)::after
  til:
  .mod-gamefacts__item::after


Version 1.0.7:
- .mod-gamefacts__item udfylder nu hele sin grid-plads.
- Item width er ændret til 100%.
- Item height er sat til 100%.
- Grid-kolonner bruger minmax(240px, 1fr), så de kan strække sig.
