const fs = require('fs');
const path = require('path');

const base = __dirname;
const data = JSON.parse(fs.readFileSync(path.join(base,'data.json'),'utf8'));
const tplDir = path.join(base,'templates');
const outDir = path.join(base,'..','dist');

if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });

function render(tpl, vars) {
  return tpl.replace(/\{\{(\w+)\}\}/g, (_, k) => vars[k] || '');
}

function write(name, content) {
  fs.writeFileSync(path.join(outDir, name + '.html'), content, 'utf8');
}

const layout = fs.readFileSync(path.join(tplDir,'layout.html'),'utf8');

const sections = [
  {
    name: 'pengumuman',
    tpl: 'announcement.html',
    vars: {
      title: 'Pengumuman',
      items: (data.announcements || []).map(a => `<article><h2>${a.title}</h2><time>${a.date}</time><p>${a.content}</p></article>`).join('\n')
    }
  },
  {
    name: 'galeri',
    tpl: 'gallery.html',
    vars: {
      title: 'Galeri',
      items: (data.gallery || []).map(g => `<figure><img src="${g.src}" alt="${g.alt}"><figcaption>${g.caption}</figcaption></figure>`).join('\n')
    }
  },
  {
    name: 'ppdb',
    tpl: 'ppdb.html',
    vars: {
      title: 'PPDB',
      description: (data.ppdb && data.ppdb.description) || '',
      requirements: ((data.ppdb && data.ppdb.requirements) || []).map(r => `<li>${r}</li>`).join('\n')
    }
  },
  {
    name: 'kegiatan',
    tpl: 'kegiatan.html',
    vars: {
      title: 'Kegiatan',
      items: (data.activities || []).map(k => `<article><h3>${k.title}</h3><time>${k.date}</time><p>${k.summary}</p></article>`).join('\n')
    }
  },
  {
    name: 'kontak',
    tpl: 'kontak.html',
    vars: {
      title: 'Kontak',
      phone: (data.contact && data.contact.phone) || '',
      email: (data.contact && data.contact.email) || '',
      address: (data.contact && data.contact.address) || ''
    }
  }
];

sections.forEach(s => {
  const tpl = fs.readFileSync(path.join(tplDir, s.tpl), 'utf8');
  const body = render(tpl, s.vars);
  const page = layout.replace('{{content}}', body)
                     .replace(/\{\{siteTitle\}\}/g, data.siteTitle || '')
                     .replace(/\{\{title\}\}/g, s.vars.title || '');
  write(s.name, page);
});

console.log('Generated pages in dist/:', sections.map(s => s.name).join(', '));
