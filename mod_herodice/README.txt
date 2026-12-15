Hero Dice – Joomla 6.1
Version 1.0.9

Funktion:
- Slår en d10.
- Kan tilføje en modifikator.
- Finder automatisk resultatet i heltetabellen.
- Fremhæver den relevante række.
- Tabellen kan vises eller skjules.

Bemærk:
Tabellen har resultater under 1 og over 10. Derfor er der en valgfri modifikator.

Installation:
System → Install → Extensions
Upload mod_herodice_v1.0.0.zip


Version 1.0.1:
- Heltetabellen er opdateret med den nye ordlyd.
- Fremhævede dele vises med fed skrift.
- < 1 dækker alle totaler på 0 eller lavere.
- 11+ dækker alle totaler på 11 eller højere.

Version 1.0.2:
- Terning og knap vises i venstre side.
- Resultatet vises i en fast ramme i højre side.
- Resultatrammen er altid synlig.
- Rammen har fast højde og ændrer ikke størrelse, når resultatet vises.
- Lange resultater scroller inde i rammen.

Version 1.0.3:
- Resultatlayout opdateret med tre bokse: Slag + Modifikator = Total.
- Resultat-range vises som badge mellem linjer.
- Resultattitel og tekst er gjort større.
- Resultatrammen har fast højde.
- Der kan vælges et billede til hvert af de 8 resultater i Joomla backend.
- Resultatbilledet vises nederst i resultatrammen.

Version 1.0.4:
- Venstre terningområde redesignet efter det nye mockup.
- Ny titel: VÆLG TERNING.
- Mulighed for at vælge eget d10-billede i Joomla backend.
- Modifikator styres nu med minus- og plus-knapper.
- Stor SLÅ D10-knap.
- Ny NULSTIL-knap nulstiller modifikator og resultat.
- Venstre panel matcher højden på resultatrammen bedre.

Version 1.0.5:
- Tal-animationen på d10 er synlig igen under selve slaget.
- Tallet vises oven på terningebilledet og skifter hurtigt 1–10 under rul.
- Tal-animationen har en let pulse-effekt.
- Terningebilledet er gjort markant mindre.
- Nulstil sætter terningen tilbage til 10.

Version 1.0.6:
- "Vælg terning" er fjernet.
- "Modifikator" er ændret til "Uheld/bonus".
- SLÅ D10-knappen er gjort mindre og mere kompakt.

Version 1.0.7:
- Uheld/bonus-feltet er gjort mindre som standard.
- Minus- og plus-knapperne er gjort mindre som standard.
- SLÅ D10-knappen er gjort mere kompakt som standard.
- Mobilstørrelserne er også justeret.

Version 1.0.8:
- hero-dice__formula-box er gjort mindre som standard.
- Mindre højde og padding.
- Mindre talstørrelse i Slag / Modifikator / Total.
- Mindre labels og operatorer (+ og =).
- Mobilstørrelserne er også reduceret.

Version 1.0.9:
- Nyt separat baggrundslag: .hero-dice__result-bg.
- Padding er flyttet til .hero-dice__result-inner.
- Baggrundsbilledet kan nu gå helt ud til kanten uden at påvirkes af content-padding.
- Resultatindholdet kan fortsat skjules med visibility uden at baggrundslaget forsvinder.

Version 1.0.13:
- Ny backend-fane: Resultater.
- Titel og beskrivelse kan redigeres for alle 8 heltetabel-resultater.
- Beskrivelsen bruger Joomla-editoren, så fed tekst kan redigeres uden HTML-kode.
- Eksisterende standardtekster bruges fortsat som fallback ved opgradering.

Version 1.0.11:
- .hero-dice__dice-name er fjernet fra terningområdet.

Version 1.0.12:
- Tal på d10 er nu grafik fra én CSS sprite i stedet for almindelig tekst.
- Sprite-grafikken er lavet ud fra de uploadede guldtal.
- Under slag kører sprite-animationen gennem tallene med CSS steps().
- Når slaget stopper, viser spriten det faktiske resultat.
- Resultat 10 har sin egen sammensatte 10-frame.

Version 1.0.13:
- Uheld/bonus-kontrollen er rettet, så input og +/- knapper ikke overlapper.
- Kontrollen bruger nu flex-layout.
- +/- knapper: 44 × 44 px.
- Input: 90 × 44 px.
- Mere specifikke modul-selectors beskytter mod globale Joomla/template-form styles.
- Kompakt mobilversion er også tilføjet.

Version 1.0.15:
- Plus/minus bruger samme CSS-sprite som v1.0.14.
- Spriten er nu embedded direkte i CSS som data-URI.
- Der tilføjes derfor ingen ny sprite-fil under installationen.
- Dette er en mere konservativ update-package til Joomla.

Version 1.0.16:
- Plus/minus hover bruger nu crossfade mellem normal og hover sprite-state.
- Overgangen er 180ms ease-in-out.
- Hover-grafikken ligger på ::after og fades ind/ud med opacity.
- Active-state har en meget let scale-effekt.

Version 1.0.17:
- Plus/minus-knapper har nu en tydelig click/press-effekt.
- Ved klik går knappen 2px ned og skalerer til 90%.
- Klikket får kort ekstra brightness og gylden glow.
- Knappen vender blødt tilbage med transition.

Version 1.0.18:
- SLÅ D10-knappen bruger nu den nye 2-state sprite.
- Øverste frame bruges som normal state.
- Nederste frame bruges som hover/focus/active state.
- Hover skifter via en blød crossfade på ::after.
- Knapteksten ligger nu i .hero-dice__roll-button-label over sprite-baggrunden.
- Spriten er embedded direkte i CSS som data-URI.

Version 1.0.19:
- SLÅ D10-knappen bruger ikke længere ::after til hover-state.
- Normal state = background-position: center top.
- Hover/focus/active = background-position: center bottom.
- Klik-effekten er bevaret.
- Dermed undgås ujævnhed fra to overlappende sprite-lag.

Version 1.0.20:
- SLÅ D10-knappen bruger nu template-billedet:
  /media/templates/site/denepiskerollepakkeleg/images/gold_btn.png
- Original sprite-størrelse: 500 × 168 px.
- Hver state er 500 × 84 px.
- Normal state bruger øverste halvdel.
- Hover/focus/active bruger nederste halvdel via background-position.
- Ingen embedded data-URI eller ::after bruges længere.

Version 1.0.21:
- Stien til gold_btn.png er rettet til en relativ sti fra modulets CSS-mappe:
  ../../templates/site/denepiskerollepakkeleg/images/gold_btn.png
- Det svarer til:
  /media/templates/site/denepiskerollepakkeleg/images/gold_btn.png

Version 1.0.22:
- SLÅ D10-knappen er gjort mindre: maks. 420 px bred.
- Knappen bruger billedets originale proportioner via aspect-ratio 500/84.
- background-size er 100% 200%, så sprite-halvdelene altid passer til knappens størrelse.
- Hover/focus har 180ms ease-in-out på scale, translate og filter.
- Sprite-positionen skifter fortsat direkte mellem top og bund for at undgå at glide gennem begge frames.
- Mobilbredden er reduceret til maks. 360 px.

Version 1.0.23:
- SLÅ D10-knappen er opdateret til den nye gold_btn.png på 500 × 282 px.
- Knappen bruger nu background-size: 100% auto og en fast knaphøjde, så kun én state vises ad gangen.
- Normal state vises fra toppen af billedet.
- Hover/focus/active vises fra bunden af billedet.
- Knapteksten skifter nu også state ved hover/focus/active med farve, text-shadow og let bevægelse.

Version 1.0.24:
- SLÅ D10-knappen er bygget om for at undgå, at den hopper og danser.
- Normal state ligger på selve knappen.
- Hover-state ligger som et overlay i ::before og fader ind med opacity.
- Hover bruger nu kun en rolig scale + fade i stedet for positionskift.
- Knapteksten skifter også state på hover/active, men uden at flytte sig.

Version 1.0.25:
- SLÅ D10-knappen er skrevet helt om.
- Selve button-elementet har ikke længere et background-image.
- Normal state ligger i ::before.
- Hover state ligger i ::after.
- Ved hover crossfader normal state ud og hover state ind.
- Hele knappen skalerer roligt til 1.025 uden translate-hop.
- Knapteksten skifter også state uden at flytte sig.

Version 1.0.26:
- SLÅ D10 follows the classic CSS sprite technique: one button, one background image.
- gold_btn.png is treated as two fixed 500 × 141 px states.
- Normal uses the top state; hover/focus/active uses the bottom state.
- No ::before/::after layers are used.
- No scale, translate or size changes are used on hover, so the button cannot jump.
- Normal background gets a -4.6% vertical compensation because the artwork inside the two sprite halves is not vertically centered the same.
- Text hover still transitions smoothly using color/text-shadow.

Version 1.0.27:
- Hover-følelsen på SLÅ D10 er gjort blødere med 240ms ease-in-out.
- Knapteksten easer nu tydeligt mellem normal og hover state.
- Tekstens color, text-shadow og opacity animeres.
- Background-position skifter stadig direkte mellem sprite-states, så knappen ikke glider gennem midten af spriten.

Version 1.0.28:
- SLÅ D10-billedet easer nu mellem normal og hover.
- Normal-state og hover-state ligger som to faste lag med samme størrelse.
- Begge lag bruger samme gold_btn.png sprite.
- Overgangen sker kun med opacity 260ms ease-in-out.
- Ingen background-position-animation, scale eller translate bruges, så knappen bliver stående helt fast.
- Teksten easer med samme 260ms timing.

Version 1.0.29:
- SLÅ D10-knappen bruger ikke længere hover-sprite-state.
- Kun normal-state fra gold_btn.png bruges.
- Hover-effekt: brightness(1.45) + translateY(-1px).
- Hover og normal bruger 220ms ease-in-out.
- Teksten har synkron hover-transition.

Version 1.0.30:
- gold_btn.png behandles nu som ét enkelt billede på 494 × 132 px.
- Knapforholdet er ændret til aspect-ratio: 494 / 132.
- background-size er ændret til 100% 100%.
- Ingen sprite-opdeling bruges længere på SLÅ D10-knappen.
- Hover-effekten brightness(1.45) + translateY(-1px) er bevaret.

Version 1.0.32:
- Bygger direkte på v1.0.30.
- Det oprindelige to-kolonne layout er bevaret.
- Terning, Uheld/bonus, SLÅ D10 og NULSTIL bliver på venstresiden.
- Slag + Modifikator = Total og resultatet bliver på højresiden.
- SLÅ D10-knappen bruger fortsat ét 494 × 132 px baggrundsbillede.
- Hover-effekten brightness(1.45) + translateY(-1px) er bevaret.
- Ingen ændringer fra v1.0.31-layoutet er medtaget.

Version 1.0.33:
- .hero-dice__result-divider er fjernet fra markup og CSS.
- .hero-dice__roller-divider er fjernet fra markup og CSS.
- Formula-label 'Total' er ændret til 'Resultat'.

Version 1.0.34:
- JS-fejl efter fjernelse af .hero-dice__result-divider er rettet.
- JavaScript refererer ikke længere til .hero-dice__result-range.
- Terning-animationen stopper nu altid korrekt.
- is-rolling fjernes og SLÅ D10-knappen genaktiveres via finally, også hvis en DOM-opdatering fejler.

Version 1.0.36:
- Safe rebuild based directly on working v1.0.34.
- Adds only .hero-dice__result-stage around result title/text/image.
- Intended for your parchment background image.
- Stage has extra bottom space so the background extends below the icon.

Version 1.0.37:
- Removed background and box-shadow from .hero-dice__formula-box.
- .hero-dice__result.is-empty .hero-dice__result-content is now visible.
- Removed margins from .hero-dice__formula.
- .hero-dice__result-stage .hero-dice__result-image now has max-width: 200px.

Version 1.0.38:
- Background er fjernet fra .hero-dice__result.

Version 1.0.39:
- Smooth scrolling til interne #links i Hero Dice.
- Links som <a href="#some-id"> scroller nu glat til elementet med det id.
- Virker både op og ned på siden.

Version 1.0.40:
- Introduktion-feltet accepterer nu HTML-tags via filter="raw".
- Introduktionen vises som HTML på frontend i stedet for escaped tekst.
- Wrapper er ændret fra <p> til <div>, så fx <p>, <strong>, <br> og <a> kan bruges korrekt.

Version 1.0.41:
- Formula-feltet "Modifikator" er omdøbt til "Uheld/bonus".

Version 1.0.42:
- Nyt dedikeret mobil-layout inspireret af referencebilledet.
- På mobil: terning -> Slag + Uheld/Bonus = Resultat -> modifier -> Slå d10 -> Nulstil.
- De tre formelfelter bliver på én række på mobil.
- Resultatpanelet er skjult før første slag på mobil.
- Desktop-layoutet er uændret.
- JavaScript synkroniserer både desktop- og mobil-formlen.
