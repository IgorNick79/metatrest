import sys,json,hashlib
from pathlib import Path
sys.path.insert(0,str(Path(__file__).resolve().parents[1]/'tmp/pdf-libs'))
import pymupdf as fitz
root=Path(__file__).resolve().parents[1]
doc=fitz.open(sys.argv[1])
items=[
('hyundai-via-rus','Завод «Хендэ Виа Рус»',[5],'2021-04','2022-09','апрель 2021 — сентябрь 2022','г. Сестрорецк, Левашовское шоссе','Монтаж металлоконструкций и кровельного профлиста, строительство склада промышленных отходов и облицовка стен с устройством отливов, парапета и доборных элементов'),
('new-holland','Новая Голландия',[2,3,4],'2025-12','2026-06','декабрь 2025 — июнь 2026','СПб, наб. Адмиралтейского канала, 2','Устройство стропильной системы кровли с разработкой КМД, изготовление и поставка металлоконструкций, демонтаж временной кровли. Подшивка и утепление кровли, изготовление и монтаж металлической лестницы, монтаж переходной антресоли. Строительство подземного мусоросборника.'),
('marine-structures','Центр строительства крупнотоннажных морских сооружений',[6],'2022-11','2023-06','ноябрь 2022 — июнь 2023','Мурманская обл., село Белокаменка','Комплекс работ по погружению шпунтовых свай длиной 19 м и 21 м, монтажу распределительного пояса и установке анкерных тяг'),
('ldm-etalon','Жилой комплекс «ЛДМ», группа Эталон',[7],'2024-06','2025-08','июнь 2024 — август 2025','СПб, ул. Профессора Попова, д. 47','Монтаж распределительного пояса'),
('road-signs','Монтаж опор для дорожных знаков',[8],'2026-03',None,'март 2026','КАД СПб, км 15+060','Комплекс работ по монтажу опор с устройством фундаментов'),
('reconstruction','Реконструкция здания',[9],'2025-04','2025-05','апрель — май 2025','г. Подольск, ул. Ак. Доллежаля, д. 3, стр. 2','Комплекс работ по монтажу металлоконструкций')]
result=[]
for i,(key,title,pages,start,end,period,location,description) in enumerate(items):
    photos=[]
    out=root/'public/assets/images/projects'/key
    out.mkdir(parents=True,exist_ok=True)
    seen=set()
    for number in pages:
        page=doc[number-1]
        images=[]
        for image in page.get_image_info(xrefs=True):
            x0,y0,x1,y1=image['bbox']
            if image['xref'] and x1-x0>120 and y1-y0>100 and y0>180:
                images.append(image)
        images.sort(key=lambda im:(round(im['bbox'][1]/10),im['bbox'][0]))
        for im in images:
            identity=(number,im['xref'],tuple(im['bbox']))
            if identity in seen: continue
            seen.add(identity)
            raw=doc.extract_image(im['xref'])
            name=f'page-{number:02d}-{len(photos)+1:02d}.{raw["ext"]}'
            (out/name).write_bytes(raw['image'])
            photos.append('/assets/images/projects/'+key+'/'+name)
    result.append(dict(key=key,match_alias=key,title=title,menuindex=(i+1)*10,source_pages=pages,start_month=start,end_month=end,period=period,location=location,description=description,cover=photos[0] if photos else None,gallery=photos,existing_update_fields=['menuindex','project_start_date','project_end_date','project_period','object_image','object_large_image','simplegallery'],warnings=['В PDF указан только март 2026; дата окончания не задана'] if end is None else []))
(root/'imports').mkdir(exist_ok=True)
(root/'imports/projects.json').write_text(json.dumps(dict(format=1,source_sha256=hashlib.sha256(Path(sys.argv[1]).read_bytes()).hexdigest(),projects=result),ensure_ascii=False,indent=2)+'\n',encoding='utf-8')
print([(p['key'],len(p['gallery'])) for p in result])
