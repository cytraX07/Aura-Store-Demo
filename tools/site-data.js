/* ==========================================================================
   PM SHRI Atal Utkrisht Government Inter College, Guptakashi
   Central content file — used by the static demo builder (tools/build-static.js)
   Keep this in sync with php-app/database/schema.sql seed data.
   ========================================================================== */

const school = {
  nameHi: 'पी.एम. श्री अटल उत्कृष्ट राजकीय इंटर कॉलेज',
  name: 'PM SHRI Atal Utkrisht Government Inter College',
  shortName: 'PM SHRI GIC Guptakashi',
  tagline: 'Shiksha Se Shikhar Tak — education that reaches the peaks',
  scheme: 'A PM SHRI (PM Schools for Rising India) Institution',
  board: 'Uttarakhand Board of School Education (UBSE), Ramnagar',
  established: '1962',
  classes: 'Class VI to XII — Science & Arts streams',
  address: 'Guptakashi, Rudraprayag, Uttarakhand — 246439',
  phone: '+91 1364 234 567',
  mobile: '+91 94100 00000',
  email: 'office@pmshriguptakashi.edu.in',
  hours: 'Monday – Saturday, 8:00 AM – 2:30 PM',
  mapQuery: 'Guptakashi,+Rudraprayag,+Uttarakhand+246439',
  youtube: 'https://www.youtube.com/',
  facebook: 'https://www.facebook.com/',
  demoNote: 'Demo website — content is representative sample data.'
};

const stats = [
  { value: '640+', label: 'Students Enrolled' },
  { value: '28', label: 'Teaching Faculty' },
  { value: '6–12', label: 'Classes Offered' },
  { value: '98%', label: 'Board Pass Rate 2025' }
];

const nav = [
  { href: 'index.html', label: 'Home' },
  { href: 'about.html', label: 'About Us' },
  { href: 'facilities.html', label: 'Facilities' },
  { href: 'academics.html', label: 'Academics' },
  { href: 'admissions.html', label: 'Admissions' },
  { href: 'achievements.html', label: 'Achievements' },
  { href: 'events.html', label: 'Events' },
  { href: 'news.html', label: 'News & Notices' },
  { href: 'gallery.html', label: 'Gallery' },
  { href: 'contact.html', label: 'Contact' }
];

const notices = [
  { date: '2026-11-28', text: 'Admission open for Class VI (Session 2026–27) — last date 20 December 2026.', tag: 'Admission' },
  { date: '2026-11-24', text: 'Half-yearly examination time table for Classes VI–XII released.', tag: 'Examination' },
  { date: '2026-11-18', text: 'Annual Sports Meet 2026 scheduled on 12–13 December at the school ground.', tag: 'Event' },
  { date: '2026-11-11', text: 'Special assembly for National Education Day — parents are welcome.', tag: 'Notice' },
  { date: '2026-11-05', text: 'PM SHRI ICT lab upgraded with 10 new computer systems.', tag: 'Facility' }
];

const news = [
  {
    slug: 'annual-sports-meet-2026',
    title: 'Annual Sports Meet 2026 to be held on 12–13 December',
    date: '2026-11-18',
    category: 'Events',
    image: 'assets/img/activity.jpg',
    excerpt: 'Track events, kabaddi, kho-kho and volleyball competitions will be held over two days, with an inter-house championship trophy for the winning house.',
    body: [
      'The Annual Sports Meet of PM SHRI Atal Utkrisht Government Inter College, Guptakashi will be held on 12 and 13 December 2026 on the school playground. Students from all four houses — Atal, Kalam, Tagore and Gandhi — will compete for the inter-house championship trophy.',
      'Events include 100 m, 200 m and relay races, long jump, high jump, kabaddi, kho-kho, volleyball and a march-past. A yoga demonstration by Class VI and VII students will open the meet on the first morning.',
      'Parents and guardians are cordially invited to attend. Class teachers will circulate the participation list by 5 December; students are advised to report to the sports in-charge with their house T-shirts.'
    ]
  },
  {
    slug: 'board-results-2026',
    title: 'Class X and XII board results improve for the third year',
    date: '2026-05-26',
    category: 'Achievement',
    image: 'assets/img/smart-class.jpg',
    excerpt: '98% of students cleared the UBSE board examination this year, with fourteen students scoring above 90% and three securing positions in the district merit list.',
    body: [
      'Students of PM SHRI Atal Utkrisht Government Inter College, Guptakashi have recorded a 98 percent pass rate in the Uttarakhand Board examinations for the session 2025–26. Fourteen students scored above 90 percent and three students secured places in the district merit list.',
      'The principal attributed the result to continuous assessment classes, evening doubt-clearing sessions and the school’s PM SHRI smart classroom programme, which allowed teachers to revise lessons with digital content.',
      'The school management committee congratulated the students, teachers and parents, and reaffirmed its plan to expand the science stream laboratory hours in the coming session.'
    ]
  },
  {
    slug: 'smart-classroom-programme',
    title: 'PM SHRI smart classroom programme expands to all sections',
    date: '2026-09-14',
    category: 'Facilities',
    image: 'assets/img/hero-campus.jpg',
    excerpt: 'Six interactive panels and a digital content library are now available for every section from Class VI to XII, covering science, mathematics and social science.',
    body: [
      'Under the PM SHRI scheme, the school has installed six interactive flat panels across its academic block. Every section from Class VI to XII now has at least four digital periods a week.',
      'A curated content library mapped to the UBSE syllabus covers science experiments, mathematics visualisations, map work and English language labs. Teachers received a three-day training workshop on integrating the panels with their lesson plans.',
      'The ICT lab has also been upgraded with ten additional computer systems, taking the total to twenty-four working stations for practical and vocational sessions.'
    ]
  },
  {
    slug: 'van-mahotsav-plantation',
    title: 'Van Mahotsav: 300 saplings planted on campus',
    date: '2026-07-22',
    category: 'Events',
    image: 'assets/img/activity.jpg',
    excerpt: 'The eco-club, in partnership with the forest department nursery, planted deodar, oak and rhododendron saplings along the school boundary.',
    body: [
      'The eco-club of the school observed Van Mahotsav with a plantation drive on the campus boundary. Three hundred saplings of deodar, banj oak and rhododendron were planted with support from the forest department nursery at Guptakashi.',
      'Each section has adopted a patch of ten saplings and will maintain a watering roster through the year. Students also prepared a wall magazine on the theme of Himalayan biodiversity.',
      'The eco-club coordinator said the saplings will be geo-tagged and their survival recorded every quarter as part of the school’s green campus report.'
    ]
  }
];

const events = [
  {
    title: 'Annual Sports Meet 2026',
    date: '2026-12-12',
    time: '9:00 AM onwards',
    venue: 'School Playground',
    description: 'Two days of athletics, kabaddi, kho-kho and volleyball, ending with the inter-house championship and prize distribution.'
  },
  {
    title: 'Annual Function & Cultural Evening',
    date: '2026-12-22',
    time: '4:00 PM – 8:00 PM',
    venue: 'School Auditorium Ground',
    description: 'Folk dance of Garhwal, a Hindi play, choir performances and the academic prize distribution ceremony.'
  },
  {
    title: 'Republic Day Celebration',
    date: '2027-01-26',
    time: '8:00 AM',
    venue: 'School Courtyard',
    description: 'Flag hoisting by the chief guest, march-past by the scout and guide wing, followed by a cultural programme.'
  },
  {
    title: 'Science & Mathematics Exhibition',
    date: '2027-02-06',
    time: '10:00 AM – 3:00 PM',
    venue: 'Science Block',
    description: 'Working models and experiments prepared by students of Classes VIII to XII, judged by faculty from a nearby degree college.'
  },
  {
    title: 'Career Guidance Workshop for Class XII',
    date: '2027-02-18',
    time: '11:00 AM',
    venue: 'Smart Classroom 1',
    description: 'A session on competitive examinations, scholarships and vocational pathways for students of the science and arts streams.'
  }
];

const achievements = [
  {
    year: '2026',
    title: 'District Level Kabaddi Champions',
    text: 'Senior boys team won the Rudraprayag district kabaddi championship and qualified for the state-level meet.'
  },
  {
    year: '2026',
    title: 'Three Positions in UBSE District Merit List',
    text: 'Students of Class X and XII secured places in the district merit list, with a best score of 94.6 percent.'
  },
  {
    year: '2025',
    title: 'State Level Science Exhibition — Second Prize',
    text: 'A working model on spring water conservation for hill villages won second prize at the Uttarakhand state science exhibition.'
  },
  {
    year: '2025',
    title: 'Swachh Vidyalaya Puraskar — District Recognition',
    text: 'Recognised for water conservation, waste segregation and toilets maintained to standard throughout the year.'
  },
  {
    year: '2024',
    title: 'Bal Vaigyanik Pratiyogita Winners',
    text: 'Two junior teams placed in the top five at the regional Bal Vaigyanik competition held at Srinagar, Garhwal.'
  },
  {
    year: '2024',
    title: 'Best Eco-Club Award, Rudraprayag',
    text: 'The school eco-club was awarded for a year-long plantation, water audit and cleanliness campaign.'
  }
];

const facilities = [
  {
    icon: 'monitor',
    title: 'PM SHRI Smart Classrooms',
    text: 'Six interactive panels with syllabus-mapped digital content for every section from Class VI to XII.'
  },
  {
    icon: 'flask',
    title: 'Science Laboratories',
    text: 'Separate physics, chemistry and biology labs with apparatus and safety equipment for board practicals.'
  },
  {
    icon: 'laptop',
    title: 'ICT & Computer Lab',
    text: 'Twenty-four working stations with broadband connectivity and a digital literacy curriculum.'
  },
  {
    icon: 'book',
    title: 'Library & Reading Room',
    text: 'Over 6,000 titles in Hindi and English, reference material for competitive exams and daily newspapers.'
  },
  {
    icon: 'trophy',
    title: 'Sports Ground & Yoga',
    text: 'Playground for kabaddi, kho-kho, volleyball and athletics, plus a covered space for yoga sessions.'
  },
  {
    icon: 'droplet',
    title: 'Safe Drinking Water',
    text: 'RO purified drinking water points on every floor, tested and logged every month.'
  },
  {
    icon: 'shield',
    title: 'Health & Sanitation',
    text: 'Separate toilets for girls and boys, sanitary napkin vending, first-aid room and periodic health camps.'
  },
  {
    icon: 'utensils',
    title: 'Mid-Day Meal Kitchen',
    text: 'Hygienic kitchen with a daily menu, tasting register and community monitoring of meals served.'
  },
  {
    icon: 'bus',
    title: 'Accessibility & Transport',
    text: 'Ramp access, handrails and a school bus route connecting nearby villages of the Kedarnath valley.'
  },
  {
    icon: 'users',
    title: 'Girls’ Common Room',
    text: 'A dedicated rest room with counselling space and a female teacher on duty during school hours.'
  },
  {
    icon: 'bulb',
    title: 'Vocational & Skill Lab',
    text: 'Introductory skill modules in information technology and retail under the NSQF framework.'
  },
  {
    icon: 'camera',
    title: 'Safety & CCTV',
    text: 'Campus-wide CCTV coverage, visitor register at the gate and a grievance box in the corridor.'
  }
];

const gallery = [
  { img: 'assets/img/hero-campus.jpg', caption: 'Main academic block in the morning', tall: true },
  { img: 'assets/img/smart-class.jpg', caption: 'Smart classroom session, Class IX' },
  { img: 'assets/img/activity.jpg', caption: 'Kabaddi practice on the school ground' }
];

const downloads = [
  { title: 'Admission Form 2026–27 (Class VI)', type: 'PDF', size: '180 KB' },
  { title: 'Half-Yearly Examination Time Table', type: 'PDF', size: '96 KB' },
  { title: 'School Calendar & Holiday List 2026', type: 'PDF', size: '140 KB' },
  { title: 'Syllabus — Classes VI to XII (UBSE)', type: 'PDF', size: '1.2 MB' }
];

const admissionSteps = [
  { step: '01', title: 'Collect or download the form', text: 'Forms are available at the school office from 9:00 AM to 1:00 PM, or download the PDF from this website.' },
  { step: '02', title: 'Submit documents', text: 'Attach the birth certificate, transfer certificate, previous report card, Aadhaar copy and two photographs.' },
  { step: '03', title: 'Verification & interaction', text: 'The office verifies documents and schedules a short interaction with the child and guardian.' },
  { step: '04', title: 'Confirmation of seat', text: 'Selected candidates are informed by SMS and the list is displayed on the school notice board.' }
];

const admissionDocs = [
  'Birth certificate (municipal or panchayat record)',
  'Transfer certificate from the previous school',
  'Report card of the last class passed',
  'Aadhaar card copy of the student and one guardian',
  'Caste and income certificates, if applicable',
  'Two recent passport-size photographs',
  'Bank passbook copy for scholarship / DBT linkage'
];

const faculty = [
  { name: 'Dr. R. S. Negi', role: 'Principal', subject: 'Physics' },
  { name: 'Smt. Meena Rawat', role: 'Vice Principal', subject: 'Hindi' },
  { name: 'Shri D. C. Semwal', role: 'PGT', subject: 'Mathematics' },
  { name: 'Smt. Kavita Bisht', role: 'PGT', subject: 'Biology' }
];

module.exports = {
  school, stats, nav, notices, news, events, achievements,
  facilities, gallery, downloads, admissionSteps, admissionDocs, faculty
};
