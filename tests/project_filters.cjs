const fs=require('fs'),vm=require('vm'),assert=require('assert');
const code=fs.readFileSync('public/assets/js/main.js','utf8').split('// Project catalog filters use editable project tags; no navigation or page reload.')[1];
const buttons=['all','metal','pile','roof','design','concrete'].map(key=>({dataset:{projectFilter:key},classList:{toggle(){}},setAttribute(){},addEventListener(_,fn){this.click=fn}}));
const cards=['Металлоконструкции\nКровля','Шпунтовые работы','КМД / Проектирование'].map(tags=>({dataset:{projectTags:tags},hidden:false}));const empty={hidden:true};
vm.runInNewContext(code,{document:{querySelector(s){return s==='.project-filters'?{querySelectorAll(){return buttons}}:empty},querySelectorAll(){return cards}}});
buttons[1].click();assert.deepStrictEqual(cards.map(x=>x.hidden),[false,true,true]);buttons[2].click();assert.deepStrictEqual(cards.map(x=>x.hidden),[true,false,true]);buttons[4].click();assert.deepStrictEqual(cards.map(x=>x.hidden),[true,true,false]);buttons[5].click();assert.strictEqual(empty.hidden,false);buttons[0].click();assert(cards.every(x=>!x.hidden));assert(empty.hidden);console.log('PASS: metal, pile, design, empty result and reset filters');
