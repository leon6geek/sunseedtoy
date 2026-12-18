// Single source of truth for company facts used across pages, JSON-LD and llms.txt.
// Items marked TODO were not in the supplied materials: confirm before launch.
export const company = {
  name: 'Sunseed Toys',
  legalName: 'SUNSEED INTERNATIONAL LIMITED',
  url: 'https://sunseedtoy.com',
  logo: '/images/sunseed-toys-logo.png',
  email: 'emma@sunseedtoy.com',
  salesContact: 'Emma Lam',
  wechat: 'Emma66130',
  // TODO: catalog shows "86 1382586130" (10 digits) - confirm the full mobile / WhatsApp number.
  phone: '',
  whatsapp: '',
  // TODO: confirm factory city / address, year founded, factory size, staff.
  address: { locality: '', region: 'Guangdong', country: 'CN' },
  brands: ['Sunseed Toys', 'Baby Sweet Love', 'Fun Star'],
  certifications: [
    { name: 'BSCI', short: 'social audit', desc: 'amfori Business Social Compliance Initiative audit' },
    { name: 'TÜV Rheinland', short: 'testing partner', desc: 'Third-party testing and inspection partner' },
    { name: 'SQP', short: 'supplier qualification', desc: 'Supplier Qualification Program' },
    { name: 'WCA', short: 'workplace audit', desc: 'Workplace Conditions Assessment' },
    { name: 'ISO', short: 'quality system', desc: 'ISO quality management system' },
  ],
  retailPartners: ['Walmart'],
  tradeShow: {
    name: 'HKTDC Hong Kong Toys & Games Fair 2027',
    booth: '1A-E28',
    start: '2027-01-11',
    end: '2027-01-14',
    venue: 'Hong Kong Convention and Exhibition Centre',
    address: '1 Expo Drive, Wan Chai, Hong Kong',
  },
  // Form handler endpoint (e.g. Formspree / Web3Forms / own API). Empty = mailto fallback.
  formEndpoint: '',
  replyPromise: 'one business day',
};
