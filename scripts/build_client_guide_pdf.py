from pathlib import Path
import sys,re,html,datetime
root=Path(__file__).resolve().parents[1]
# Standard Python packages are preferred; local tooling cache is optional.
if (root/'tmp/pdf-libs').is_dir():sys.path.insert(0,str(root/'tmp/pdf-libs'))
from markdown_it import MarkdownIt
from reportlab.platypus import BaseDocTemplate,PageTemplate,Frame,Paragraph,Spacer,PageBreak,Table,TableStyle,ListFlowable,ListItem,KeepTogether,Image
from reportlab.platypus.tableofcontents import TableOfContents
from reportlab.lib.styles import ParagraphStyle
from reportlab.lib import colors
from reportlab.lib.enums import TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.units import mm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
for name,file in [('Guide','arial.ttf'),('GuideBold','arialbd.ttf'),('GuideItalic','ariali.ttf'),('GuideCode','consola.ttf')]:pdfmetrics.registerFont(TTFont(name,'C:/Windows/Fonts/'+file))
pdfmetrics.registerFontFamily('Guide',normal='Guide',bold='GuideBold',italic='GuideItalic',boldItalic='GuideBold')
NAVY=colors.HexColor('#070C2B');ORANGE=colors.HexColor('#DE531D');INK=colors.HexColor('#253047');MUTED=colors.HexColor('#667085');LINE=colors.HexColor('#D8DDE6');PALE=colors.HexColor('#F3F5F9')
styles={
 'body':ParagraphStyle('Body',fontName='Guide',fontSize=10.2,leading=14.8,textColor=INK,spaceAfter=6,splitLongWords=True,allowWidows=0,allowOrphans=0),
 'h2':ParagraphStyle('Section',fontName='GuideBold',fontSize=17,leading=21,textColor=NAVY,spaceBefore=17,spaceAfter=11,keepWithNext=True),
 'h3':ParagraphStyle('Subsection',fontName='GuideBold',fontSize=11.5,leading=16,textColor=NAVY,spaceBefore=10,spaceAfter=7,keepWithNext=True),
 'cell':ParagraphStyle('Cell',fontName='Guide',fontSize=9.4,leading=13,textColor=INK,spaceAfter=0,splitLongWords=True),
 'cellhead':ParagraphStyle('CellHead',fontName='GuideBold',fontSize=9.4,leading=13,textColor=colors.white),
 'toc':ParagraphStyle('Contents',fontName='Guide',fontSize=11,leading=19,textColor=NAVY,leftIndent=0,firstLineIndent=0,spaceBefore=5),
 'cover':ParagraphStyle('Cover',fontName='GuideBold',fontSize=34,leading=40,textColor=NAVY),
 'cover_title':ParagraphStyle('CoverTitle',fontName='Guide',fontSize=23,leading=30,textColor=NAVY),
 'note':ParagraphStyle('Note',fontName='Guide',fontSize=10,leading=15,textColor=MUTED),
}
def clean(s):return s.replace('\u2011','-').replace('\u2013','-').replace('\u2014','-').replace('\u200b','')
def inline(t):
 out=''
 for c in t.children or []:
  typ=c.type
  if typ=='text':out+=html.escape(clean(c.content))
  elif typ=='code_inline':out+='<font name="GuideCode" size="9.3" color="#27344E">'+html.escape(clean(c.content))+'</font>'
  elif typ=='strong_open':out+='<b>'
  elif typ=='strong_close':out+='</b>'
  elif typ=='em_open':out+='<i>'
  elif typ=='em_close':out+='</i>'
  elif typ=='softbreak':out+=' '
  elif typ=='hardbreak':out+='<br/>'
  elif typ=='link_open':out+='<link href="'+html.escape(c.attrGet('href'),quote=True)+'" color="#284D85">'
  elif typ=='link_close':out+='</link>'
  else:out+=html.escape(clean(c.content))
 return out
class GuideDoc(BaseDocTemplate):
 def afterFlowable(self,f):
  if isinstance(f,Paragraph) and f.style.name=='Section' and f.getPlainText()!='Содержание':
   text=f.getPlainText();key='section-'+str(getattr(self,'section_counter',0));self.section_counter=getattr(self,'section_counter',0)+1
   self.canv.bookmarkPage(key);self.canv.addOutlineEntry(text,key,0,False);self.notify('TOCEntry',(0,text,self.page,key))
 def beforeDocument(self):self.section_counter=0

def chrome(canv,doc):
 canv.saveState();w,h=A4
 if doc.page>1:
  canv.setFillColor(NAVY);canv.setFont('GuideBold',8.8);canv.drawString(19*mm,h-14*mm,'МЕТАТРЕСТ')
  canv.setFillColor(MUTED);canv.setFont('Guide',8.5);canv.drawRightString(w-19*mm,h-14*mm,'Инструкция по редактированию сайта')
  canv.setStrokeColor(LINE);canv.line(19*mm,h-17*mm,w-19*mm,h-17*mm)
 canv.setStrokeColor(LINE);canv.line(19*mm,17*mm,w-19*mm,17*mm)
 canv.setFillColor(MUTED);canv.setFont('Guide',8);canv.drawString(19*mm,11*mm,'Работа с содержимым через административную панель');canv.drawRightString(w-19*mm,11*mm,str(doc.page));canv.restoreState()
out=root/'output/pdf/MetaTrest-client-guide.pdf';out.parent.mkdir(parents=True,exist_ok=True);doc=GuideDoc(str(out),pagesize=A4,leftMargin=19*mm,rightMargin=19*mm,topMargin=24*mm,bottomMargin=23*mm,title='МетаТрест: инструкция по редактированию сайта',author='МетаТрест',pageCompression=1)
frame=Frame(doc.leftMargin,doc.bottomMargin,doc.width,doc.height,id='body',leftPadding=0,rightPadding=0,topPadding=0,bottomPadding=0)
doc.addPageTemplates(PageTemplate(id='guide',frames=frame,onPage=chrome))
story=[Spacer(1,34*mm),Paragraph('МетаТрест',styles['cover']),Spacer(1,13*mm),Paragraph('Инструкция<br/>по редактированию сайта',styles['cover_title']),Spacer(1,12*mm),Table([['']],colWidths=[42*mm],rowHeights=[1.6*mm],hAlign='LEFT',style=[('BACKGROUND',(0,0),(-1,-1),ORANGE)]),Spacer(1,17*mm),Paragraph('Тексты · Фотографии · Проекты<br/>Документы · Вопросы и ответы',styles['body']),Spacer(1,29*mm),Paragraph('Для сотрудника, который обновляет содержимое сайта.<br/>Знание программирования не требуется.',styles['note']),Spacer(1,8*mm),Paragraph('Основной домен: <b>trestmeta.ru</b><br/>Тестовый сайт: metro.hat-trick.ru',styles['note']),PageBreak(),Paragraph('Содержание',styles['h2'])]
toc=TableOfContents();toc.levelStyles=[styles['toc']];story +=[toc,PageBreak()]
tokens=MarkdownIt('commonmark').enable('table').parse((root/'docs/client-guide.md').read_text(encoding='utf8'))
i=0
while i<len(tokens):
 t=tokens[i]
 if t.type=='heading_open':
  level=int(t.tag[1:]);s=inline(tokens[i+1]);i+=3
  if level==1:continue
  story.append(Paragraph(s,styles['h2' if level==2 else 'h3']));continue
 if t.type=='paragraph_open':
  children=tokens[i+1].children or []
  if len(children)==1 and children[0].type=='image':
   image_path=(root/'docs'/children[0].attrGet('src')).resolve()
   if not image_path.is_relative_to((root/'docs').resolve()):raise ValueError('Image outside docs')
   img=Image(str(image_path));ratio=doc.width/img.imageWidth
   img.drawWidth=doc.width;img.drawHeight=img.imageHeight*ratio
   story.append(KeepTogether([img,Spacer(1,5),Paragraph(html.escape(children[0].content),styles['note'])]))
  else:story.append(Paragraph(inline(tokens[i+1]),styles['body']))
  i+=3;continue
 if t.type in ['bullet_list_open','ordered_list_open']:
  ordered=t.type=='ordered_list_open';end=t.type.replace('open','close');depth=1;items=[];j=i+1;current=[]
  while j<len(tokens):
   c=tokens[j]
   if c.type==t.type:depth+=1
   if c.type==end:
    depth-=1
    if depth==0:break
   if c.type=='list_item_open' and depth==1:current=[]
   elif c.type=='inline' and depth==1:current.append(Paragraph(inline(c),styles['body']))
   elif c.type=='list_item_close' and depth==1:items.append(ListItem(current,leftIndent=0))
   j+=1
  story.append(ListFlowable(items,bulletType='1' if ordered else 'bullet',start=int(t.attrGet('start') or 1) if ordered else None,leftIndent=16,bulletFontName='Guide',bulletFontSize=9.5,bulletColor=ORANGE if not ordered else INK,spaceAfter=6));i=j+1;continue
 if t.type=='table_open':
  rows=[];j=i+1;row=[];header=True
  while tokens[j].type!='table_close':
   c=tokens[j]
   if c.type=='tr_open':row=[]
   elif c.type=='inline':row.append(Paragraph(inline(c),styles['cellhead' if header else 'cell']))
   elif c.type=='tr_close':rows.append(row)
   elif c.type=='thead_close':header=False
   j+=1
  widths=[doc.width*.34,doc.width*.66] if len(rows[0])==2 else [doc.width/len(rows[0])]*len(rows[0])
  table=Table(rows,colWidths=widths,repeatRows=1,hAlign='LEFT');table.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,0),NAVY),('VALIGN',(0,0),(-1,-1),'TOP'),('LEFTPADDING',(0,0),(-1,-1),9),('RIGHTPADDING',(0,0),(-1,-1),9),('TOPPADDING',(0,0),(-1,-1),8),('BOTTOMPADDING',(0,0),(-1,-1),8),('ROWBACKGROUNDS',(0,1),(-1,-1),[PALE,colors.white]),('LINEBELOW',(0,0),(-1,-1),.35,LINE)]));
  prefix=[]
  if story and isinstance(story[-1],Paragraph) and story[-1].style.name=='Body':prefix.insert(0,story.pop())
  if story and isinstance(story[-1],Paragraph) and story[-1].style.name in ['Section','Subsection']:prefix.insert(0,story.pop())
  story +=[KeepTogether(prefix+[table,Spacer(1,10)])];i=j+1;continue
 i+=1
doc.multiBuild(story)
print(out, out.stat().st_size)
