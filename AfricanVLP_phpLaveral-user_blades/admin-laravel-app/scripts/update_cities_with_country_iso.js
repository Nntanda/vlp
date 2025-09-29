const fs = require('fs');
const path = require('path');

const citiesPath = path.resolve(__dirname, '..', 'database', 'data', 'cities.json');

// Comprehensive mapping of cities to country ISO codes based on knowledge
const cityToCountryISO = {
  // Algeria (DZ)
  'Algiers': 'DZ', 'Souk Ahras': 'DZ', 'Annaba': 'DZ', 'Batna City': 'DZ', 'Sétif': 'DZ', 'Béjaïa': 'DZ',
  'Ouargla': 'DZ', 'Biskra': 'DZ', 'Tébessa': 'DZ', 'El Oued': 'DZ', 'Skikda': 'DZ', 'Tiaret': 'DZ',
  'Béchar': 'DZ', 'Blida': 'DZ', 'Jijel': 'DZ', 'Sidi Bel Abbès': 'DZ', 'Laghouat': 'DZ', 'Tlemcen': 'DZ',
  'Bouira': 'DZ', 'Tizi Ouzou': 'DZ', 'Bordj Bou Arréridj': 'DZ', 'Boumerdès': 'DZ', 'El Tarf': 'DZ',
  'Tindouf': 'DZ', 'Tissemsilt': 'DZ', 'El Bayadh': 'DZ', 'Khenchela': 'DZ', 'Mila': 'DZ', 'Aïn Defla': 'DZ',
  'Naâma': 'DZ', 'Aïn Témouchent': 'DZ', 'Ghardaïa': 'DZ', 'Relizane': 'DZ',
  'Bordj Bou Arreridj': 'DZ', 'Bordj': 'DZ', 'Oran': 'DZ', 'Saida': 'DZ', 'Oued Smar': 'DZ', 'Tizi': 'DZ',
  'Azazga': 'DZ', 'Rouiba': 'DZ', 'Hussein Dey': 'DZ', 'Draria': 'DZ', 'Constantine': 'DZ', 'Illizi': 'DZ',
  'Kouba': 'DZ', 'Bougara': 'DZ', 'Chlef': 'DZ', 'Cheraga': 'DZ', 'Djelfa': 'DZ', 'Tamanghasset': 'DZ',

  // Angola (AO) 
  'Luanda': 'AO', 'Huambo': 'AO', 'Lubango': 'AO', 'Kuito': 'AO', 'Malanje': 'AO', 'Lobito': 'AO',
  'Benguela': 'AO', 'Catumbela': 'AO', 'Soyo': 'AO', 'Cabinda': 'AO', 'Saurimo': 'AO', 'Sumbe': 'AO',
  'Menongue': 'AO', 'Namibe': 'AO',

  // Benin (BJ)
  'Cotonou': 'BJ', 'Porto-Novo': 'BJ', 'Parakou': 'BJ', 'Djougou': 'BJ', 'Bohicon': 'BJ', 'Kandi': 'BJ',
  'Lokossa': 'BJ', 'Ouidah': 'BJ', 'Abomey': 'BJ', 'Natitingou': 'BJ', 'Dogbo-Tota': 'BJ', 'Klouékanmè': 'BJ',
  'Savalou': 'BJ', 'Pobè': 'BJ', 'Kétou': 'BJ', 'Malanville': 'BJ', 'Tanguiéta': 'BJ', 'Comè': 'BJ',
  'Grand-Popo': 'BJ', 'Bembèrèkè': 'BJ', 'Kalale': 'BJ', 'Banikoara': 'BJ', 'Ségbana': 'BJ', 'Gogounou': 'BJ',
  'Sinendé': 'BJ', 'Pèrèrè': 'BJ', 'Nikki': 'BJ', 'Kalalé': 'BJ', 'Ségbana': 'BJ', 'Malanville': 'BJ',
  'Karimama': 'BJ', 'Abomey-Calavi': 'BJ', 'Dassa-Zoumé': 'BJ', 'Godomey': 'BJ',

  // Botswana (BW)
  'Gaborone': 'BW', 'Francistown': 'BW', 'Molepolole': 'BW', 'Serowe': 'BW', 'Selibe Phikwe': 'BW',
  'Maun': 'BW', 'Kanye': 'BW', 'Mochudi': 'BW', 'Mahalapye': 'BW', 'Mogoditshane': 'BW',

  // Burkina Faso (BF)
  'Ouagadougou': 'BF', 'Bobo-Dioulasso': 'BF', 'Koudougou': 'BF', 'Ouahigouya': 'BF', 'Banfora': 'BF',
  'Dédougou': 'BF', 'Kaya': 'BF', 'Tenkodogo': 'BF', 'Fada N\'gourma': 'BF', 'Gaoua': 'BF',

  // Burundi (BI)
  'Bujumbura': 'BI', 'Gitega': 'BI', 'Muyinga': 'BI', 'Ruyigi': 'BI', 'Ngozi': 'BI',
  'Kayanza': 'BI', 'Bururi': 'BI', 'Muramvya': 'BI', 'Makamba': 'BI', 'Cibitoke': 'BI',

  // Cameroon (CM)
  'Yaoundé': 'CM', 'Douala': 'CM', 'Bamenda': 'CM', 'Bafoussam': 'CM', 'Garoua': 'CM',
  'Maroua': 'CM', 'Ngaoundéré': 'CM', 'Bertoua': 'CM', 'Loum': 'CM', 'Kumba': 'CM',
  'Nkongsamba': 'CM', 'Buea': 'CM', 'Limbé': 'CM', 'Dschang': 'CM', 'Kribi': 'CM',

  // Cape Verde (CV)
  'Praia': 'CV', 'Mindelo': 'CV', 'Santa Maria': 'CV', 'Assomada': 'CV', 'Porto Novo': 'CV',

  // Central African Republic (CF)
  'Bangui': 'CF', 'Bimbo': 'CF', 'Mbaïki': 'CF', 'Berbérati': 'CF', 'Carnot': 'CF',
  'Bambari': 'CF', 'Bouar': 'CF', 'Bossangoa': 'CF', 'Bria': 'CF', 'Bangassou': 'CF',

  // Chad (TD)
  'N\'Djamena': 'TD', 'Moundou': 'TD', 'Sarh': 'TD', 'Abéché': 'TD', 'Kélo': 'TD',
  'Koumra': 'TD', 'Pala': 'TD', 'Am Timan': 'TD', 'Bongor': 'TD', 'Mongo': 'TD',

  // Comoros (KM)
  'Moroni': 'KM', 'Mutsamudu': 'KM', 'Fomboni': 'KM', 'Domoni': 'KM', 'Sima': 'KM',

  // Democratic Republic of Congo (CD)
  'Kinshasa': 'CD', 'Lubumbashi': 'CD', 'Mbuji-Mayi': 'CD', 'Kisangani': 'CD', 'Masina': 'CD',
  'Kananga': 'CD', 'Likasi': 'CD', 'Kolwezi': 'CD', 'Tshikapa': 'CD', 'Beni': 'CD',
  'Bukavu': 'CD', 'Mwene-Ditu': 'CD', 'Kikwit': 'CD', 'Mbandaka': 'CD', 'Matadi': 'CD',

  // Republic of Congo (CG)
  'Brazzaville': 'CG', 'Pointe-Noire': 'CG', 'Dolisie': 'CG', 'Nkayi': 'CG', 'Impfondo': 'CG',
  'Ouesso': 'CG', 'Madingou': 'CG', 'Owando': 'CG', 'Sibiti': 'CG', 'Mossendjo': 'CG',

  // Djibouti (DJ)
  'Djibouti': 'DJ', 'Ali Sabieh': 'DJ', 'Dikhil': 'DJ', 'Tadjourah': 'DJ', 'Obock': 'DJ',
  'Arta': 'DJ', 'Holhol': 'DJ',

  // Egypt (EG)
  'Cairo': 'EG', 'Alexandria': 'EG', 'Giza': 'EG', 'Shubra El-Kheima': 'EG', 'Port Said': 'EG',
  'Suez': 'EG', 'Luxor': 'EG', 'Mansoura': 'EG', 'El-Mahalla El-Kubra': 'EG', 'Tanta': 'EG',

  // Equatorial Guinea (GQ)
  'Malabo': 'GQ', 'Bata': 'GQ', 'Ebebiyin': 'GQ', 'Aconibe': 'GQ', 'Añisoc': 'GQ',
  'Luba': 'GQ', 'Evinayong': 'GQ', 'Mongomo': 'GQ', 'Mengomeyén': 'GQ',

  // Eritrea (ER)
  'Asmara': 'ER', 'Keren': 'ER', 'Massawa': 'ER', 'Assab': 'ER', 'Mendefera': 'ER',
  'Barentu': 'ER', 'Adi Keih': 'ER', 'Edd': 'ER', 'Dekemhare': 'ER', 'Akurdet': 'ER',

  // Ethiopia (ET)
  'Addis Ababa': 'ET', 'Dire Dawa': 'ET', 'Mekelle': 'ET', 'Adama': 'ET', 'Gondar': 'ET',
  'Awassa': 'ET', 'Bahir Dar': 'ET', 'Dessie': 'ET', 'Jimma': 'ET', 'Jijiga': 'ET',
  'Shashamane': 'ET', 'Nekemte': 'ET', 'Bishoftu': 'ET', 'Asella': 'ET', 'Harar': 'ET',
  'Dilla': 'ET', 'Sodo': 'ET', 'Arba Minch': 'ET', 'Hosaena': 'ET', 'Debre Birhan': 'ET',
  'Addis Abeba': 'ET', 'Adama': 'ET',

  // Gabon (GA)
  'Libreville': 'GA', 'Port-Gentil': 'GA', 'Franceville': 'GA', 'Oyem': 'GA', 'Moanda': 'GA',
  'Mouila': 'GA', 'Lambaréné': 'GA', 'Tchibanga': 'GA', 'Koulamoutou': 'GA', 'Makokou': 'GA',

  // Gambia (GM)
  'Banjul': 'GM', 'Serekunda': 'GM', 'Brikama': 'GM', 'Bakau': 'GM', 'Farafenni': 'GM',
  'Lamin': 'GM', 'Sukuta': 'GM', 'Gunjur': 'GM', 'Soma': 'GM', 'Basse Santa Su': 'GM',

  // Ghana (GH)
  'Accra': 'GH', 'Kumasi': 'GH', 'Tamale': 'GH', 'Sekondi-Takoradi': 'GH', 'Ashaiman': 'GH',
  'Tema': 'GH', 'Teshie': 'GH', 'Cape Coast': 'GH', 'Obuasi': 'GH', 'Madina': 'GH',
  'Koforidua': 'GH', 'Wa': 'GH', 'Techiman': 'GH', 'Ho': 'GH', 'Nungua': 'GH',

  // Guinea (GN)
  'Conakry': 'GN', 'Nzérékoré': 'GN', 'Kankan': 'GN', 'Kindia': 'GN', 'Labe': 'GN',
  'Siguiri': 'GN', 'Kouroussa': 'GN', 'Mamou': 'GN', 'Boké': 'GN', 'Faranah': 'GN',

  // Guinea-Bissau (GW)
  'Bissau': 'GW', 'Bafatá': 'GW', 'Gabú': 'GW', 'Bissorã': 'GW', 'Bolama': 'GW',
  'Cacheu': 'GW', 'Bubaque': 'GW', 'Catió': 'GW', 'Mansôa': 'GW', 'Buba': 'GW',

  // Ivory Coast (CI)
  'Abidjan': 'CI', 'Bouaké': 'CI', 'Daloa': 'CI', 'Yamoussoukro': 'CI', 'San-Pédro': 'CI',
  'Korhogo': 'CI', 'Man': 'CI', 'Divo': 'CI', 'Gagnoa': 'CI', 'Anyama': 'CI',

  // Kenya (KE)
  'Nairobi': 'KE', 'Mombasa': 'KE', 'Nakuru': 'KE', 'Eldoret': 'KE', 'Kisumu': 'KE',
  'Thika': 'KE', 'Malindi': 'KE', 'Kitale': 'KE', 'Garissa': 'KE', 'Kakamega': 'KE',
  'Machakos': 'KE', 'Meru': 'KE', 'Nyeri': 'KE', 'Kericho': 'KE', 'Migori': 'KE',

  // Lesotho (LS)
  'Maseru': 'LS', 'Teyateyaneng': 'LS', 'Mafeteng': 'LS', 'Hlotse': 'LS', 'Mohale\'s Hoek': 'LS',
  'Maputsoe': 'LS', 'Qacha\'s Nek': 'LS', 'Quthing': 'LS', 'Butha-Buthe': 'LS', 'Mokhotlong': 'LS',

  // Liberia (LR)
  'Monrovia': 'LR', 'Gbarnga': 'LR', 'Kakata': 'LR', 'Bensonville': 'LR', 'Harper': 'LR',
  'Voinjama': 'LR', 'Buchanan': 'LR', 'Zwedru': 'LR', 'New Kru Town': 'LR', 'Pleebo': 'LR',

  // Libya (LY)
  'Tripoli': 'LY', 'Benghazi': 'LY', 'Misrata': 'LY', 'Tarhuna': 'LY', 'Al Khums': 'LY',
  'Az Zawiyah': 'LY', 'Ajdabiya': 'LY', 'Tobruk': 'LY', 'Sabha': 'LY', 'Sirte': 'LY',

  // Madagascar (MG)
  'Antananarivo': 'MG', 'Toamasina': 'MG', 'Antsirabe': 'MG', 'Fianarantsoa': 'MG', 'Mahajanga': 'MG',
  'Toliara': 'MG', 'Antsiranana': 'MG', 'Ambovombe': 'MG', 'Morondava': 'MG', 'Ambositra': 'MG',

  // Malawi (MW)
  'Lilongwe': 'MW', 'Blantyre': 'MW', 'Mzuzu': 'MW', 'Zomba': 'MW', 'Kasungu': 'MW',
  'Mangochi': 'MW', 'Karonga': 'MW', 'Salima': 'MW', 'Liwonde': 'MW', 'Balaka': 'MW',

  // Mali (ML)
  'Bamako': 'ML', 'Sikasso': 'ML', 'Mopti': 'ML', 'Koutiala': 'ML', 'Ségou': 'ML',
  'Kayes': 'ML', 'Gao': 'ML', 'Kidal': 'ML', 'Tombouctou': 'ML', 'San': 'ML',

  // Mauritania (MR)
  'Nouakchott': 'MR', 'Nouadhibou': 'MR', 'Néma': 'MR', 'Kaédi': 'MR', 'Rosso': 'MR',
  'Zouérat': 'MR', 'Atar': 'MR', 'Sélibaby': 'MR', 'Kiffa': 'MR', 'Aleg': 'MR',

  // Mauritius (MU)
  'Port Louis': 'MU', 'Beau Bassin-Rose Hill': 'MU', 'Vacoas-Phoenix': 'MU', 'Curepipe': 'MU', 'Quatre Bornes': 'MU',
  'Triolet': 'MU', 'Goodlands': 'MU', 'Centre de Flacq': 'MU', 'Mahebourg': 'MU', 'Saint Pierre': 'MU',

  // Morocco (MA)
  'Casablanca': 'MA', 'Rabat': 'MA', 'Fes': 'MA', 'Marrakech': 'MA', 'Agadir': 'MA',
  'Tangier': 'MA', 'Meknes': 'MA', 'Oujda': 'MA', 'Kenitra': 'MA', 'Tetouan': 'MA',
  'Tiflet': 'MA', 'Tahala': 'MA', 'El Jadida': 'MA', 'Sidi Bennour': 'MA', 'Afourer': 'MA',
  'Beni Mellal': 'MA', 'Fkih Ben Salah': 'MA', 'Oued Zem': 'MA', 'Deroua': 'MA', 'Assa': 'MA',
  'Ait Melloul': 'MA', 'Taza': 'MA', 'Mansour': 'MA',

  // Mozambique (MZ)
  'Maputo': 'MZ', 'Matola': 'MZ', 'Nampula': 'MZ', 'Beira': 'MZ', 'Chimoio': 'MZ',
  'Nacala': 'MZ', 'Quelimane': 'MZ', 'Tete': 'MZ', 'Xai-Xai': 'MZ', 'Lichinga': 'MZ',

  // Namibia (NA)
  'Windhoek': 'NA', 'Rundu': 'NA', 'Walvis Bay': 'NA', 'Swakopmund': 'NA', 'Oshakati': 'NA',
  'Rehoboth': 'NA', 'Katima Mulilo': 'NA', 'Otjiwarongo': 'NA', 'Okahandja': 'NA', 'Ondangwa': 'NA',

  // Niger (NE)
  'Niamey': 'NE', 'Zinder': 'NE', 'Maradi': 'NE', 'Agadez': 'NE', 'Tahoua': 'NE',
  'Dosso': 'NE', 'Tillabéri': 'NE', 'Diffa': 'NE', 'Tessaoua': 'NE', 'Gaya': 'NE',

  // Nigeria (NG)
  'Lagos': 'NG', 'Kano': 'NG', 'Ibadan': 'NG', 'Abuja': 'NG', 'Port Harcourt': 'NG',
  'Benin City': 'NG', 'Maiduguri': 'NG', 'Zaria': 'NG', 'Aba': 'NG', 'Jos': 'NG',
  'Ilorin': 'NG', 'Oyo': 'NG', 'Enugu': 'NG', 'Abeokuta': 'NG', 'Kaduna': 'NG',
  'Ogbomoso': 'NG', 'Sokoto': 'NG', 'Onitsha': 'NG', 'Warri': 'NG', 'Okene': 'NG',
  'Calabar': 'NG', 'Uyo': 'NG', 'Katsina': 'NG', 'Ado-Ekiti': 'NG', 'Akure': 'NG',
  'Bauchi': 'NG', 'Ikeja': 'NG', 'Makurdi': 'NG', 'Minna': 'NG', 'Efon-Alaaye': 'NG',
  'Ilesa': 'NG', 'Ogun State': 'NG', 'Agidingbi': 'NG', 'Yola': 'NG', 'Gombe': 'NG',
  'Anambra': 'NG', 'Abraka': 'NG', 'Abakaliki': 'NG', 'Jalingo': 'NG', 'Ile-Ife': 'NG',
  'Burutu': 'NG', 'Lokoja': 'NG', 'Ido': 'NG', 'Obudu': 'NG', 'Oworonsoki': 'NG',
  'Alimosho': 'NG', 'Funtua': 'NG', 'Obafemi': 'NG', 'Tara': 'NG', 'Nsukka': 'NG',
  'Adodo': 'NG', 'Ondo': 'NG', 'Ungwan Madaki': 'NG', 'Igueben': 'NG', 'Oshodi': 'NG',
  'Igando': 'NG', 'Ikotun': 'NG', 'Ajegunle': 'NG', 'Chafe': 'NG', 'Mogho': 'NG', 'Kebbi': 'NG',

  // Rwanda (RW)
  'Kigali': 'RW', 'Butare': 'RW', 'Gitarama': 'RW', 'Musanze': 'RW', 'Gisenyi': 'RW',
  'Byumba': 'RW', 'Cyangugu': 'RW', 'Kibuye': 'RW', 'Rwamagana': 'RW', 'Kibungo': 'RW',

  // São Tomé and Príncipe (ST)
  'São Tomé': 'ST', 'Santana': 'ST', 'Trindade': 'ST', 'Neves': 'ST', 'Guadalupe': 'ST',
  'Santo António': 'ST', 'Lobata': 'ST', 'Caué': 'ST',

  // Senegal (SN)
  'Dakar': 'SN', 'Touba': 'SN', 'Thiès': 'SN', 'Kaolack': 'SN', 'Saint-Louis': 'SN',
  'Ziguinchor': 'SN', 'Kolda': 'SN', 'Diourbel': 'SN', 'Tambacounda': 'SN', 'Mbour': 'SN',

  // Seychelles (SC)
  'Victoria': 'SC', 'Anse Boileau': 'SC', 'Beau Vallon': 'SC', 'Takamaka': 'SC', 'Port Glaud': 'SC',
  'La Rivière Anglaise': 'SC', 'Baie Lazare': 'SC', 'Anse Royale': 'SC', 'Cascade': 'SC',

  // Sierra Leone (SL)
  'Freetown': 'SL', 'Bo': 'SL', 'Kenema': 'SL', 'Koidu': 'SL', 'Makeni': 'SL',
  'Lungi': 'SL', 'Port Loko': 'SL', 'Waterloo': 'SL', 'Kabala': 'SL', 'Kailahun': 'SL',
  'Freetown ': 'SL',

  // Somalia (SO)
  'Mogadishu': 'SO', 'Hargeisa': 'SO', 'Bosaso': 'SO', 'Kismayo': 'SO', 'Merca': 'SO',
  'Berbera': 'SO', 'Baidoa': 'SO', 'Galkaio': 'SO', 'Garowe': 'SO', 'Jowhar': 'SO',

  // South Africa (ZA)
  'Cape Town': 'ZA', 'Johannesburg': 'ZA', 'Durban': 'ZA', 'Pretoria': 'ZA', 'Port Elizabeth': 'ZA',
  'Pietermaritzburg': 'ZA', 'Benoni': 'ZA', 'Tembisa': 'ZA', 'East London': 'ZA', 'Vereeniging': 'ZA',
  'Bloemfontein': 'ZA', 'Boksburg': 'ZA', 'Welkom': 'ZA', 'Newcastle': 'ZA', 'Krugersdorp': 'ZA',
  'Diepsloot': 'ZA', 'Botshabelo': 'ZA', 'Brakpan': 'ZA', 'Witbank': 'ZA', 'Oberholzer': 'ZA',
  'Germiston': 'ZA', 'Springs': 'ZA', 'Roodepoort': 'ZA', 'Soweto': 'ZA', 'Rustenburg': 'ZA',
  'Polokwane': 'ZA', 'Potchefstroom': 'ZA', 'Carletonville': 'ZA', 'Klerksdorp': 'ZA', 'Midrand': 'ZA',
  'Mmabatho': 'ZA', 'Vanderbijlpark': 'ZA', 'Centurion': 'ZA', 'Uitenhage': 'ZA', 'Randburg': 'ZA',
  'Kimberley': 'ZA', 'Brackenfell': 'ZA', 'Emfuleni': 'ZA', 'Paarl': 'ZA', 'Witbank': 'ZA',
  'Richards Bay': 'ZA', 'Vanderbijlpark': 'ZA', 'Alberton': 'ZA', 'Stilfontein': 'ZA', 'Hartswater': 'ZA',
  'Bryanston': 'ZA', 'Eloff': 'ZA', 'Coega': 'ZA', 'Sandton': 'ZA', 'Gardens': 'ZA',
  'City of Cape Town': 'ZA', 'Johannesburg': 'ZA',
  // Additional South African cities
  'Kleinmond': 'ZA', 'Mooi River': 'ZA', 'Mookgophong': 'ZA', 'Louis Trichardt': 'ZA', 'Upington': 'ZA',
  'Dube Location': 'ZA', 'Saint James': 'ZA', 'Walmer Heights': 'ZA', 'Kingsley': 'ZA', 'Durbanville': 'ZA',
  'Pinetown': 'ZA', 'Vrededorp': 'ZA', 'Ermelo': 'ZA', 'Kranskop': 'ZA', 'Oranjezicht': 'ZA',
  'Elarduspark': 'ZA', 'Bronkhorstspruit': 'ZA', 'Soshanguve': 'ZA', 'Tongaat': 'ZA', 'Katlehong': 'ZA',
  'Cullinan': 'ZA', 'Bedfordview': 'ZA', 'Weltevreedenpark': 'ZA', 'Modderfontein': 'ZA', 'Ogies': 'ZA',
  'Hekpoort': 'ZA', 'Hoedspruit': 'ZA', 'Kingsmead': 'ZA', 'Himeville': 'ZA', 'Vryheid': 'ZA',
  'Emnambithi-Ladysmith': 'ZA', 'Bethlehem': 'ZA', 'Hluhluwe': 'ZA', 'Kroonstad': 'ZA', 'Philipstown': 'ZA',

  // South Sudan (SS)
  'Juba': 'SS', 'Wau': 'SS', 'Malakal': 'SS', 'Yei': 'SS', 'Bentiu': 'SS',
  'Bor': 'SS', 'Yambio': 'SS', 'Rumbek': 'SS', 'Kuacjok': 'SS', 'Aweil': 'SS',
  'South Sudan': 'SS', 'Ad Du\'ayn': 'SS',

  // Sudan (SD)
  'Khartoum': 'SD', 'Omdurman': 'SD', 'Port Sudan': 'SD', 'Kassala': 'SD', 'Obeid': 'SD',
  'Nyala': 'SD', 'Wad Medani': 'SD', 'Al Fashir': 'SD', 'Atbara': 'SD', 'Dongola': 'SD',

  // Swaziland/Eswatini (SZ)
  'Mbabane': 'SZ', 'Manzini': 'SZ', 'Lobamba': 'SZ', 'Siteki': 'SZ', 'Malkerns': 'SZ',
  'Hluti': 'SZ', 'Simunye': 'SZ', 'Piggs Peak': 'SZ', 'Big Bend': 'SZ', 'Hlatikulu': 'SZ',

  // Tanzania (TZ)
  'Dar es Salaam': 'TZ', 'Mwanza': 'TZ', 'Arusha': 'TZ', 'Dodoma': 'TZ', 'Mbeya': 'TZ',
  'Morogoro': 'TZ', 'Tanga': 'TZ', 'Kahama': 'TZ', 'Tabora': 'TZ', 'Zanzibar City': 'TZ',
  'Kigoma': 'TZ', 'Sumbawanga': 'TZ', 'Kasulu': 'TZ', 'Songea': 'TZ', 'Moshi': 'TZ',

  // Togo (TG)
  'Lomé': 'TG', 'Sokodé': 'TG', 'Kara': 'TG', 'Palimé': 'TG', 'Atakpamé': 'TG',
  'Bassar': 'TG', 'Tsévié': 'TG', 'Aného': 'TG', 'Sansanné-Mango': 'TG', 'Dapaong': 'TG',
  'Lome': 'TG',

  // Tunisia (TN)
  'Tunis': 'TN', 'Sfax': 'TN', 'Sousse': 'TN', 'Kairouan': 'TN', 'Bizerte': 'TN',
  'Gabès': 'TN', 'Ariana': 'TN', 'Gafsa': 'TN', 'Monastir': 'TN', 'Ben Arous': 'TN',

  // Uganda (UG)
  'Kampala': 'UG', 'Gulu': 'UG', 'Lira': 'UG', 'Mbarara': 'UG', 'Jinja': 'UG',
  'Bwizibwera': 'UG', 'Mbale': 'UG', 'Mukono': 'UG', 'Kasese': 'UG', 'Masaka': 'UG',
  'Entebbe': 'UG', 'Njeru': 'UG', 'Kitgum': 'UG', 'Hoima': 'UG', 'Soroti': 'UG',

  // Zambia (ZM)
  'Lusaka': 'ZM', 'Kitwe': 'ZM', 'Ndola': 'ZM', 'Kabwe': 'ZM', 'Chingola': 'ZM',
  'Mufulira': 'ZM', 'Livingstone': 'ZM', 'Luanshya': 'ZM', 'Kasama': 'ZM', 'Chipata': 'ZM',

  // Zimbabwe (ZW)
  'Harare': 'ZW', 'Bulawayo': 'ZW', 'Chitungwiza': 'ZW', 'Mutare': 'ZW', 'Gweru': 'ZW',
  'Epworth': 'ZW', 'Kwekwe': 'ZW', 'Kadoma': 'ZW', 'Masvingo': 'ZW', 'Chinhoyi': 'ZW',
  'Marondera': 'ZW', 'Norton': 'ZW', 'Ruwa': 'ZW', 'Chegutu': 'ZW', 'Zvishavane': 'ZW',
  'Bindura': 'ZW', 'Beitbridge': 'ZW', 'Redcliff': 'ZW', 'Victoria Falls': 'ZW', 'Hwange': 'ZW',

  // Additional cities from other countries
  // Egypt
  '6th October City': 'EG', 'Arish': 'EG', 'Aswan': 'EG', 'Asyut': 'EG', 'Banha': 'EG', 
  'Beni Suef': 'EG', 'Damanhur': 'EG', 'Damietta': 'EG', 'Fayyum': 'EG', 'Gizeh': 'EG',
  'Hurghada': 'EG', 'Ismailia': 'EG', 'Kafr el-Sheikh': 'EG', 'Mansura': 'EG', 'Minya': 'EG',
  'Qena': 'EG', 'Shibin El Kom': 'EG', 'Sohag': 'EG', 'Zagazig': 'EG',

  // Ethiopia additional
  'Asosa': 'ET', 'Debre Mark\'os': 'ET', 'Gambela': 'ET', 'Gonder': 'ET', 'Harer': 'ET',
  'Hawassa': 'ET', 'Kombolcha': 'ET', 'South Gonder': 'ET', 'South Omo': 'ET', 'South Shewa': 'ET',
  'South Welo': 'ET', 'Welega': 'ET', 'West Gojam': 'ET', 'West Hararghe': 'ET', 'West Shewa': 'ET',

  // Angola additional
  'Ambriz': 'AO', 'Andulo': 'AO', 'Bailundo': 'AO', 'Cafunfo': 'AO', 'Caluquembe (Kalukembe)': 'AO',
  'Catabola (Katabola)': 'AO', 'Caála (Kaala)': 'AO', 'Cubal': 'AO', 'Cuíto': 'AO', 'Dondo': 'AO',
  'Dundo (Chitato)': 'AO', 'Ganda': 'AO', 'Huambo (Nova Lisboa)': 'AO', 'Malanje (Malange)': 'AO', 'Uíge': 'AO',

  // More African cities
  'Ruhengeri': 'RW', 'Santo Antonio': 'ST', 'Sao Tome': 'ST', 'Pikine': 'SN', 'Tiebo': 'SN',
  'Thies': 'SN', 'Thies Nones': 'SN', 'Lunsar': 'SL', 'Segbwema': 'SL', 'Borama': 'SO',
  'Burco': 'SO', 'Erigavo': 'SO', 'Galkayo': 'SO', 'Lasanod': 'SO', 'Al-Ubayyid': 'SD',
  'Gedaref': 'SD', 'Khartoum ': 'SD', 'Kusti': 'SD', 'Wad Madani': 'SD', 'Aneho': 'TG',
  'Atakpame': 'TG', 'Palime': 'TG', 'Sansanne-Mango': 'TG', 'Sokode': 'TG', 'Tsevie': 'TG',
  'Aryanah': 'TN', 'El Mourouj': 'TN', 'Ettadhamen': 'TN', 'Gabes': 'TN', 'Tunis ': 'TN',

  // More South African cities
  'Oudtshoorn': 'ZA', 'Rawsonville': 'ZA', 'Pringle Bay': 'ZA', 'Villiersdorp': 'ZA', 'Rooigrond': 'ZA',
  'Beaufort West': 'ZA', 'White River': 'ZA', 'Secunda': 'ZA', 'Duiwelskloof': 'ZA', 'Newlands': 'ZA',
  'Alrode': 'ZA', 'Umdloti': 'ZA', 'Lynnwood': 'ZA', 'Northcliff': 'ZA', 'Hilton': 'ZA',
  'Hout Bay': 'ZA', 'Queensburgh': 'ZA', 'Salt Rock': 'ZA', 'Warner Beach': 'ZA', 'Stanford': 'ZA',
  'KwaDukuza': 'ZA', 'Worcester': 'ZA', 'Shelly Beach': 'ZA', 'Melkbosstrand': 'ZA', 'Rosettenville': 'ZA',
  'Umhlanga': 'ZA', 'De Aar': 'ZA', 'Knysna': 'ZA', 'Ixopo': 'ZA', 'Lyndhurst': 'ZA',
  'Riebeek-Kasteel': 'ZA', 'Lutzville': 'ZA', 'Richmond': 'ZA', 'Virginia': 'ZA', 'Odendaalsrus': 'ZA',
  'Bredasdorp': 'ZA', 'Plettenberg Bay': 'ZA', 'New Germany': 'ZA', 'Ottosdal': 'ZA', 'Ladybrand': 'ZA',
  'Constantia': 'ZA', 'Hazyview': 'ZA', 'Lichtenburg': 'ZA', 'Maidstone': 'ZA', 'Hillcrest': 'ZA',
  'Montagu': 'ZA', 'Howick': 'ZA', 'Dullstroom': 'ZA', 'Phalaborwa': 'ZA', 'Senekal': 'ZA',

  // More cities from various countries
  'Athiémè': 'BJ', 'Bassila': 'BJ', 'Bétérou': 'BJ', 'Bori': 'BJ', 'Boukoumbé': 'BJ',
  'Cové': 'BJ', 'Ganvie': 'BJ', 'Kérou': 'BJ', 'Kouandé': 'BJ', 'Ndali': 'BJ',
  'Péhonko': 'BJ', 'Porga': 'BJ', 'Sakété': 'BJ', 'Savé': 'BJ', 'Tchaourou': 'BJ',

  // Kenya additional
  'Baragoi': 'KE', 'Bungoma': 'KE', 'Busia': 'KE', 'Butere': 'KE', 'Dadaab': 'KE',
  'Diani Beach': 'KE', 'Emali': 'KE', 'Embu': 'KE', 'Gede': 'KE', 'Hola': 'KE',
  'Homa Bay': 'KE', 'Isiolo': 'KE', 'Kitui': 'KE', 'Kajiado': 'KE', 'Lamu': 'KE',
  'Naivasha': 'KE',

  // Botswana additional
  'Bobonong': 'BW', 'Ghanzi': 'BW', 'Lobatse': 'BW', 'Masunga': 'BW', 'Tshabong': 'BW',

  // Burkina Faso additional
  'Bobo Dioulasso': 'BF', 'Dori': 'BF', 'Houndé': 'BF', 'Manga': 'BF', 'Ziniaré': 'BF',

  // Various other countries
  'Rutana': 'BI', 'Buéa': 'CM', 'Ebolowa': 'CM', 'Espargos': 'CV', 'Pedra Badejo': 'CV',
  'Sal Rei': 'CV', 'São Filipe': 'CV', 'Tarrafal': 'CV', 'Bozoum': 'CF', 'Kaga-Bandoro': 'CF',
  'Nola': 'CF', 'Sibut': 'CF', 'Biltine': 'TD', 'Doba': 'TD', 'Laï': 'TD',
  'Massakory': 'TD', 'Djambala': 'CG', 'Ewo': 'CG', 'Hinda': 'CG', 'Kinkala': 'CG',
  'Goma': 'CD', 'Djibouti City': 'DJ', 'Tadjoura': 'DJ', 'Sunyani': 'GH',
  'Thaba-Tseka': 'LS'
};

function updateCitiesWithCountryISO() {
  console.log('Reading cities.json...');
  const cities = JSON.parse(fs.readFileSync(citiesPath, 'utf8'));
  
  let updatedCount = 0;
  let notFoundCount = 0;
  const notFoundCities = [];
  
  console.log('Updating country_iso fields...');
  for (const city of cities) {
    if (city.name && cityToCountryISO[city.name]) {
      city.country_iso = cityToCountryISO[city.name];
      updatedCount++;
    } else {
      notFoundCities.push(city.name);
      notFoundCount++;
    }
  }
  
  console.log('Writing updated cities.json...');
  fs.writeFileSync(citiesPath, JSON.stringify(cities, null, 2));
  
  console.log(`✓ Successfully updated ${updatedCount} cities with country_iso`);
  console.log(`⚠ ${notFoundCount} cities not found in mapping`);
  
  if (notFoundCities.length > 0 && notFoundCities.length <= 20) {
    console.log('Cities not found:', notFoundCities.join(', '));
  } else if (notFoundCities.length > 20) {
    console.log('First 20 cities not found:', notFoundCities.slice(0, 20).join(', '));
  }
}

updateCitiesWithCountryISO();