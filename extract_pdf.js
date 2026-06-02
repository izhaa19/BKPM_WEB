const fs = require('fs');
const { PDFParse } = require('C:/Users/meizh/AppData/Roaming/npm/node_modules/pdf-parse/dist/pdf-parse/cjs/index.cjs');

const pdfPath = "d:\\TUGAS IZHA\\SEMESTER 4\\PROJECT_LARAVEL\\PROJECT_LARAVEL\\BKPM-TIF40706 - Workshop Sistem Informasi Web Framework.pdf";
const dataBuffer = fs.readFileSync(pdfPath);

const parser = new PDFParse({ data: dataBuffer });

parser.getText().then(function(result) {
    const text = result.text;
    
    // Save full text for inspection
    fs.writeFileSync("d:\\TUGAS IZHA\\SEMESTER 4\\PROJECT_LARAVEL\\full_text.txt", text);
    
    const start = text.indexOf('ACARA 17');
    const end17 = text.indexOf('ACARA 18');
    
    let section = '';
    if (start !== -1) {
        section = end17 !== -1 ? text.substring(start, end17) : text.substring(start, start + 25000);
        console.log('=== ACARA 17 FOUND ===');
        console.log(section);
    } else {
        console.log('ACARA 17 not found. Searching for any ACARA...');
        let idx = 0;
        let count = 0;
        while ((idx = text.indexOf('ACARA', idx)) !== -1 && count < 30) {
            console.log(text.substring(idx, idx + 80));
            idx += 5;
            count++;
        }
        console.log('\nTotal text length:', text.length);
        console.log('\nFirst 500 chars:', text.substring(0, 500));
    }
}).catch(err => {
    console.error('Error:', err.message);
});
