/* Demo District -> Area/Thana data. Replace with the Laravel API (GET /locations); verify the list before launch. */
import fs from 'node:fs';
const D = `Bagerhat:Bagerhat Sadar,Chitalmari,Fakirhat,Kachua,Mollahat,Mongla,Morrelganj,Rampal,Sarankhola
Bandarban:Bandarban Sadar,Ali Kadam,Lama,Naikhongchhari,Rowangchhari,Ruma,Thanchi
Barguna:Barguna Sadar,Amtali,Bamna,Betagi,Patharghata,Taltali
Barishal:Barishal Sadar,Agailjhara,Babuganj,Bakerganj,Banaripara,Gaurnadi,Hizla,Mehendiganj,Muladi,Wazirpur
Bhola:Bhola Sadar,Burhanuddin,Char Fasson,Daulatkhan,Lalmohan,Manpura,Tazumuddin
Bogura:Bogura Sadar,Adamdighi,Dhunat,Dhupchanchia,Gabtali,Kahaloo,Nandigram,Sariakandi,Shajahanpur,Sherpur,Shibganj,Sonatola
Brahmanbaria:Brahmanbaria Sadar,Akhaura,Ashuganj,Bancharampur,Bijoynagar,Kasba,Nabinagar,Nasirnagar,Sarail
Chandpur:Chandpur Sadar,Faridganj,Haimchar,Haziganj,Kachua,Matlab Dakshin,Matlab Uttar,Shahrasti
Chapainawabganj:Chapainawabganj Sadar,Bholahat,Gomastapur,Nachole,Shibganj
Chattogram:Kotwali,Panchlaish,Chandgaon,Double Mooring,Halishahar,Khulshi,Pahartali,Bayazid Bostami,Patenga,Bandar,Anwara,Banshkhali,Boalkhali,Chandanaish,Fatikchhari,Hathazari,Lohagara,Mirsharai,Patiya,Rangunia,Raozan,Sandwip,Satkania,Sitakunda,Karnaphuli
Chuadanga:Chuadanga Sadar,Alamdanga,Damurhuda,Jibannagar
Cox's Bazar:Cox's Bazar Sadar,Chakaria,Kutubdia,Maheshkhali,Pekua,Ramu,Teknaf,Ukhia
Cumilla:Cumilla Adarsha Sadar,Cumilla Sadar Dakshin,Barura,Brahmanpara,Burichang,Chandina,Chauddagram,Daudkandi,Debidwar,Homna,Laksam,Meghna,Monohorgonj,Muradnagar,Nangalkot,Titas
Dhaka:Adabor,Badda,Banani,Bangshal,Bhashantek,Cantonment,Chawkbazar,Dakshinkhan,Darus Salam,Demra,Dhanmondi,Gendaria,Gulshan,Hatirjheel,Hazaribagh,Jatrabari,Kadamtali,Kafrul,Kalabagan,Kamrangirchar,Khilgaon,Khilkhet,Kotwali,Lalbagh,Mirpur,Mohammadpur,Motijheel,Mugda,New Market,Pallabi,Paltan,Ramna,Rampura,Rupnagar,Sabujbagh,Shah Ali,Shahbagh,Shahjahanpur,Sher-e-Bangla Nagar (Agargaon),Shyampur,Sutrapur,Tejgaon,Tejgaon Industrial Area,Turag,Uttar Khan,Uttara East,Uttara West,Vatara,Wari,Dhamrai,Dohar,Keraniganj,Nawabganj,Savar
Dinajpur:Dinajpur Sadar,Birampur,Birganj,Biral,Bochaganj,Chirirbandar,Fulbari,Ghoraghat,Hakimpur,Kaharole,Khansama,Nawabganj,Parbatipur
Faridpur:Faridpur Sadar,Alfadanga,Bhanga,Boalmari,Char Bhadrasan,Madhukhali,Nagarkanda,Sadarpur,Saltha
Feni:Feni Sadar,Chhagalnaiya,Daganbhuiyan,Fulgazi,Parshuram,Sonagazi
Gaibandha:Gaibandha Sadar,Fulchhari,Gobindaganj,Palashbari,Sadullapur,Saghata,Sundarganj
Gazipur:Gazipur Sadar,Tongi,Kaliakair,Kaliganj,Kapasia,Sreepur
Gopalganj:Gopalganj Sadar,Kashiani,Kotalipara,Muksudpur,Tungipara
Habiganj:Habiganj Sadar,Ajmiriganj,Bahubal,Baniyachong,Chunarughat,Lakhai,Madhabpur,Nabiganj,Shayestaganj
Jamalpur:Jamalpur Sadar,Bakshiganj,Dewanganj,Islampur,Madarganj,Melandaha,Sarishabari
Jashore:Jashore Sadar,Abhaynagar,Bagherpara,Chaugachha,Jhikargachha,Keshabpur,Manirampur,Sharsha
Jhalokati:Jhalokati Sadar,Kathalia,Nalchity,Rajapur
Jhenaidah:Jhenaidah Sadar,Harinakunda,Kaliganj,Kotchandpur,Maheshpur,Shailkupa
Joypurhat:Joypurhat Sadar,Akkelpur,Kalai,Khetlal,Panchbibi
Khagrachhari:Khagrachhari Sadar,Dighinala,Guimara,Lakshmichhari,Mahalchhari,Manikchhari,Matiranga,Panchhari,Ramgarh
Khulna:Khulna Sadar,Sonadanga,Khalishpur,Daulatpur,Khan Jahan Ali,Batiaghata,Dacope,Dighalia,Dumuria,Koyra,Paikgachha,Phultala,Rupsha,Terokhada
Kishoreganj:Kishoreganj Sadar,Austagram,Bajitpur,Bhairab,Hossainpur,Itna,Karimganj,Katiadi,Kuliarchar,Mithamain,Nikli,Pakundia,Tarail
Kurigram:Kurigram Sadar,Bhurungamari,Char Rajibpur,Chilmari,Nageshwari,Phulbari,Rajarhat,Raumari,Ulipur
Kushtia:Kushtia Sadar,Bheramara,Daulatpur,Khoksa,Kumarkhali,Mirpur
Lakshmipur:Lakshmipur Sadar,Kamalnagar,Raipur,Ramganj,Ramgati
Lalmonirhat:Lalmonirhat Sadar,Aditmari,Hatibandha,Kaliganj,Patgram
Madaripur:Madaripur Sadar,Dasar,Kalkini,Rajoir,Shibchar
Magura:Magura Sadar,Mohammadpur,Shalikha,Sreepur
Manikganj:Manikganj Sadar,Daulatpur,Ghior,Harirampur,Saturia,Shivalaya,Singair
Meherpur:Meherpur Sadar,Gangni,Mujibnagar
Moulvibazar:Moulvibazar Sadar,Barlekha,Juri,Kamalganj,Kulaura,Rajnagar,Sreemangal
Munshiganj:Munshiganj Sadar,Gazaria,Lohajang,Sirajdikhan,Sreenagar,Tongibari
Mymensingh:Mymensingh Sadar,Bhaluka,Dhobaura,Fulbaria,Gafargaon,Gauripur,Haluaghat,Ishwarganj,Muktagachha,Nandail,Phulpur,Tarakanda,Trishal
Naogaon:Naogaon Sadar,Atrai,Badalgachhi,Dhamoirhat,Manda,Mohadevpur,Niamatpur,Patnitala,Porsha,Raninagar,Sapahar
Narail:Narail Sadar,Kalia,Lohagara
Narayanganj:Narayanganj Sadar,Fatullah,Siddhirganj,Araihazar,Bandar,Rupganj,Sonargaon
Narsingdi:Narsingdi Sadar,Belabo,Monohardi,Palash,Raipura,Shibpur
Natore:Natore Sadar,Bagatipara,Baraigram,Gurudaspur,Lalpur,Naldanga,Singra
Netrokona:Netrokona Sadar,Atpara,Barhatta,Durgapur,Kalmakanda,Kendua,Khaliajuri,Madan,Mohanganj,Purbadhala
Nilphamari:Nilphamari Sadar,Dimla,Domar,Jaldhaka,Kishoreganj,Saidpur
Noakhali:Noakhali Sadar,Begumganj,Chatkhil,Companiganj,Hatiya,Kabirhat,Senbagh,Sonaimuri,Subarnachar
Pabna:Pabna Sadar,Atgharia,Bera,Bhangura,Chatmohar,Faridpur,Ishwardi,Santhia,Sujanagar
Panchagarh:Panchagarh Sadar,Atwari,Boda,Debiganj,Tetulia
Patuakhali:Patuakhali Sadar,Bauphal,Dashmina,Dumki,Galachipa,Kalapara,Mirzaganj,Rangabali
Pirojpur:Pirojpur Sadar,Bhandaria,Indurkani,Kawkhali,Mathbaria,Nazirpur,Nesarabad
Rajbari:Rajbari Sadar,Baliakandi,Goalandaghat,Kalukhali,Pangsha
Rajshahi:Boalia,Motihar,Rajpara,Shah Makhdum,Bagha,Bagmara,Charghat,Durgapur,Godagari,Mohanpur,Paba,Puthia,Tanore
Rangamati:Rangamati Sadar,Baghaichhari,Barkal,Belaichhari,Juraichhari,Kaptai,Kawkhali,Langadu,Naniarchar,Rajasthali
Rangpur:Rangpur Sadar,Badarganj,Gangachara,Kaunia,Mithapukur,Pirgachha,Pirganj,Taraganj
Satkhira:Satkhira Sadar,Assasuni,Debhata,Kalaroa,Kaliganj,Shyamnagar,Tala
Shariatpur:Shariatpur Sadar,Bhedarganj,Damudya,Gosairhat,Naria,Zajira
Sherpur:Sherpur Sadar,Jhenaigati,Nakla,Nalitabari,Sreebardi
Sirajganj:Sirajganj Sadar,Belkuchi,Chauhali,Kamarkhanda,Kazipur,Raiganj,Shahjadpur,Tarash,Ullahpara
Sunamganj:Sunamganj Sadar,Bishwamvarpur,Chhatak,Derai,Dharmapasha,Dowarabazar,Jagannathpur,Jamalganj,Shantiganj,Sullah,Tahirpur,Madhyanagar
Sylhet:Sylhet Sadar,Balaganj,Beanibazar,Bishwanath,Companiganj,Dakshin Surma,Fenchuganj,Golapganj,Gowainghat,Jaintiapur,Kanaighat,Osmani Nagar,Zakiganj
Tangail:Tangail Sadar,Basail,Bhuapur,Delduar,Dhanbari,Ghatail,Gopalpur,Kalihati,Madhupur,Mirzapur,Nagarpur,Sakhipur
Thakurgaon:Thakurgaon Sadar,Baliadangi,Haripur,Pirganj,Ranisankail`;
const out = Object.fromEntries(D.split('\n').map(l => { const [d, a] = l.split(':'); return [d, a.split(',').sort()]; }));
fs.mkdirSync('data', { recursive: true }); fs.mkdirSync('assets/js/data', { recursive: true });
fs.writeFileSync('data/bd-locations.json', JSON.stringify(out));
fs.writeFileSync('assets/js/data/bd-locations.js', `window.BT_LOCATIONS=${JSON.stringify(out)};`);
console.log(Object.keys(out).length, 'districts,', Object.values(out).flat().length, 'areas');
