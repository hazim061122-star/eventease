from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.enum.section import WD_SECTION
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.enum.style import WD_STYLE_TYPE
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

OUT = Path(r"C:\xampp\htdocs\eventease\output\completed-testing-package")
TMP = Path(r"C:\xampp\htdocs\eventease\tmp\artifacts")
OUT.mkdir(parents=True, exist_ok=True)
NAVY = "1E3A5F"; TEAL = "0F766E"; LIGHT = "E8EEF5"; GRAY = "F2F4F7"; INK = "1F2937"; WHITE = "FFFFFF"; RED="9B1C1C"

def set_font(run, size=11, bold=False, color=INK, italic=False):
    run.font.name = "Arial"; run._element.get_or_add_rPr().rFonts.set(qn("w:ascii"), "Arial"); run._element.rPr.rFonts.set(qn("w:hAnsi"), "Arial")
    run.font.size = Pt(size); run.bold = bold; run.italic = italic; run.font.color.rgb = RGBColor.from_string(color)

def shade(cell, color):
    tcPr = cell._tc.get_or_add_tcPr(); shd = tcPr.find(qn("w:shd"))
    if shd is None: shd = OxmlElement("w:shd"); tcPr.append(shd)
    shd.set(qn("w:fill"), color)

def cell_margins(cell, top=80, start=120, bottom=80, end=120):
    tc = cell._tc; tcPr = tc.get_or_add_tcPr(); tcMar = tcPr.first_child_found_in("w:tcMar")
    if tcMar is None: tcMar=OxmlElement("w:tcMar"); tcPr.append(tcMar)
    for m,v in (("top",top),("start",start),("bottom",bottom),("end",end)):
        node=tcMar.find(qn(f"w:{m}"))
        if node is None: node=OxmlElement(f"w:{m}"); tcMar.append(node)
        node.set(qn("w:w"),str(v)); node.set(qn("w:type"),"dxa")

def set_cell(cell, text, bold=False, color=INK, size=9.5, align=WD_ALIGN_PARAGRAPH.LEFT, fill=None):
    cell.text=""; p=cell.paragraphs[0]; p.alignment=align; p.paragraph_format.space_after=Pt(0); p.paragraph_format.line_spacing=1.08
    set_font(p.add_run(str(text)),size,bold,color); cell.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.CENTER; cell_margins(cell)
    if fill: shade(cell,fill)

def set_table_widths(table, widths):
    table.alignment=WD_TABLE_ALIGNMENT.CENTER; table.autofit=False
    for row in table.rows:
        for i,w in enumerate(widths): row.cells[i].width=Inches(w)
    tblPr=table._tbl.tblPr; tblW=tblPr.first_child_found_in("w:tblW")
    tblW.set(qn("w:w"),str(int(sum(widths)*1440))); tblW.set(qn("w:type"),"dxa")
    tblLayout=OxmlElement("w:tblLayout"); tblLayout.set(qn("w:type"),"fixed"); tblPr.append(tblLayout)

def add_page_field(p):
    p.alignment=WD_ALIGN_PARAGRAPH.RIGHT
    r=p.add_run("Page "); set_font(r,9,color="6B7280")
    fld=OxmlElement("w:fldSimple"); fld.set(qn("w:instr"),"PAGE"); p._p.append(fld)

def add_heading(doc,text,level=1):
    p=doc.add_paragraph(style=f"Heading {level}"); p.paragraph_format.keep_with_next=True
    p.add_run(text); return p

def add_body(doc,text,bold_label=None):
    p=doc.add_paragraph(); p.paragraph_format.space_after=Pt(6); p.paragraph_format.line_spacing=1.15
    if bold_label and text.startswith(bold_label):
        set_font(p.add_run(bold_label),11,True); set_font(p.add_run(text[len(bold_label):]),11)
    else: set_font(p.add_run(text),11)
    return p

def page_break(doc): doc.add_page_break()

def configure(doc):
    sec=doc.sections[0]; sec.page_width=Inches(8.5); sec.page_height=Inches(11); sec.top_margin=sec.bottom_margin=sec.left_margin=sec.right_margin=Inches(1); sec.header_distance=sec.footer_distance=Inches(.492)
    styles=doc.styles
    normal=styles["Normal"]; normal.font.name="Arial"; normal._element.rPr.rFonts.set(qn("w:ascii"),"Arial"); normal._element.rPr.rFonts.set(qn("w:hAnsi"),"Arial"); normal.font.size=Pt(11); normal.paragraph_format.space_after=Pt(6); normal.paragraph_format.line_spacing=1.1
    for name,size,before,after,color in [("Heading 1",16,16,8,NAVY),("Heading 2",13,12,6,TEAL),("Heading 3",12,8,4,NAVY)]:
        s=styles[name]; s.font.name="Arial"; s._element.rPr.rFonts.set(qn("w:ascii"),"Arial"); s._element.rPr.rFonts.set(qn("w:hAnsi"),"Arial"); s.font.size=Pt(size); s.font.bold=True; s.font.color.rgb=RGBColor.from_string(color); s.paragraph_format.space_before=Pt(before); s.paragraph_format.space_after=Pt(after)
    header=sec.header.paragraphs[0]; header.text="EVENTEASE | SYSTEM TEST REPORT"; header.alignment=WD_ALIGN_PARAGRAPH.LEFT; set_font(header.runs[0],9,True,"6B7280")
    add_page_field(sec.footer.paragraphs[0])

def build_chart():
    path=TMP/"test-summary-chart.png"
    img=Image.new("RGB",(1260,430),"white"); draw=ImageDraw.Draw(img)
    font_path=r"C:\Windows\Fonts\arial.ttf"; bold_path=r"C:\Windows\Fonts\arialbd.ttf"
    title=ImageFont.truetype(bold_path,30); label=ImageFont.truetype(font_path,22); value=ImageFont.truetype(bold_path,22)
    draw.text((30,20),"Testing evidence at completion",font=title,fill="#1e3a5f")
    labels=["Documented cases","Automated tests","Assertions","Resolved defects"]; vals=[12,13,50,8]; colors=["#0f766e","#1e3a5f","#4f86c6","#64748b"]
    for i,(lab,val,col) in enumerate(zip(labels,vals,colors)):
        y=90+i*78; draw.text((30,y+8),lab,font=label,fill="#374151"); x0=330; width=int(780*val/50); draw.rounded_rectangle((x0,y,x0+width,y+42),radius=8,fill=col); draw.text((x0+width+15,y+8),str(val),font=value,fill="#111827")
    img.save(path); return path

def build_test_report():
    doc=Document(); configure(doc)
    # Cover: editorial report pattern.
    for _ in range(4): doc.add_paragraph()
    p=doc.add_paragraph(); p.alignment=WD_ALIGN_PARAGRAPH.CENTER; set_font(p.add_run("SYSTEM TEST REPORT"),12,True,TEAL)
    p=doc.add_paragraph(); p.alignment=WD_ALIGN_PARAGRAPH.CENTER; p.paragraph_format.space_after=Pt(8); set_font(p.add_run("EventEase"),30,True,NAVY)
    p=doc.add_paragraph(); p.alignment=WD_ALIGN_PARAGRAPH.CENTER; set_font(p.add_run("Hotel Event Management System"),15,False,"4B5563")
    doc.add_paragraph(); doc.add_paragraph()
    meta=doc.add_table(rows=5,cols=2); meta.style="Table Grid"; set_table_widths(meta,[1.8,4.7])
    for i,(k,v) in enumerate([("Version","1.0"),("Date Submitted","2 July 2026"),("Prepared by","Muhammad Hazim bin Hariri"),("Matric No.","BCS2402-037"),("Programme","Diploma in Computer Science - DCS 6B")]): set_cell(meta.cell(i,0),k,True,NAVY,10,fill=LIGHT); set_cell(meta.cell(i,1),v,size=10)
    p=doc.add_paragraph(); p.alignment=WD_ALIGN_PARAGRAPH.CENTER; p.paragraph_format.space_before=Pt(28); set_font(p.add_run("KOLEJ PROFESIONAL MARA BERANANG"),10,True,"6B7280")
    page_break(doc)
    add_heading(doc,"Table of Contents",1)
    toc=[("1. Test Summary","3"),("1.1 Requirement Coverage","4"),("2. Test Environment","5"),("3. Defect Summary","6"),("4. Conclusion","7")]
    for title,page in toc:
        p=doc.add_paragraph(); p.paragraph_format.space_after=Pt(8); set_font(p.add_run(title),11); tab=p.add_run("\t"+page); set_font(tab,11,True,NAVY)
    add_body(doc,"Supporting evidence: EventEase Test Cases.xlsx contains the detailed test steps, expected results, actual results and pass status for FR01-FR12.")
    page_break(doc)
    add_heading(doc,"1. Test Summary",1)
    add_body(doc,"Testing validated EventEase against all twelve approved functional requirements. The approach combined requirement-based functional testing, role and ownership authorization tests, negative-path testing, database migration verification, command testing and automated Laravel feature tests.")
    t=doc.add_table(rows=7,cols=2); t.style="Table Grid"; set_table_widths(t,[3.3,3.2])
    metrics=[("Metric","Result"),("Documented functional test cases","12"),("Test cases passed","12"),("Test cases failed","0"),("Blocked / not executed","0"),("Functional requirement coverage","100% (12 of 12 FRs)"),("Automated regression suite","13 tests, 50 assertions passed")]
    for r,row in enumerate(metrics):
        for c,val in enumerate(row): set_cell(t.cell(r,c),val,bold=(r==0),color=WHITE if r==0 else INK,size=10,align=WD_ALIGN_PARAGRAPH.CENTER if c==1 else WD_ALIGN_PARAGRAPH.LEFT,fill=NAVY if r==0 else None)
    p=doc.add_paragraph(); p.alignment=WD_ALIGN_PARAGRAPH.CENTER; p.paragraph_format.space_before=Pt(12); p.add_run().add_picture(str(build_chart()),width=Inches(6.3))
    add_body(doc,"Result: all documented functional test cases passed. The percentage above is requirements coverage, not statement-level source-code coverage.")
    page_break(doc)
    add_heading(doc,"1.1 Requirement Coverage",2)
    cover=[("FR01","Event Booking","Pass"),("FR02","BEO PDF Generation","Pass"),("FR03","BEO Distribution","Pass"),("FR04","Calendar / Conflict Prevention","Pass"),("FR05","Payment Tracking","Pass"),("FR06","Automated Notifications","Pass"),("FR07","Management Reporting","Pass"),("FR08","Audit Log","Pass"),("FR09","Department Readiness","Pass"),("FR10","Role-Based Permissions","Pass"),("FR11","Authentication","Pass"),("FR12","Customer View / Change Requests","Pass")]
    t=doc.add_table(rows=1,cols=3); t.style="Table Grid"; set_table_widths(t,[1,4.3,1.2])
    for c,val in enumerate(["ID","Requirement","Result"]): set_cell(t.cell(0,c),val,True,WHITE,9.5,WD_ALIGN_PARAGRAPH.CENTER,fill=NAVY)
    for item in cover:
        cells=t.add_row().cells
        for c,val in enumerate(item): set_cell(cells[c],val,bold=(c==2),color=TEAL if c==2 else INK,size=9.5,align=WD_ALIGN_PARAGRAPH.CENTER if c!=1 else WD_ALIGN_PARAGRAPH.LEFT)
    add_heading(doc,"Validation Method",2)
    add_body(doc,"Each case was traced to one SRS functional requirement. Positive paths confirmed intended operation; negative paths confirmed rejection of overlapping bookings, invalid credentials, unauthorized financial changes, cross-department readiness changes and access to another customer's event.")
    page_break(doc)
    add_heading(doc,"2. Test Environment",1)
    env=[("Component","Configuration"),("Application","EventEase v1.0 - Laravel 12.62.0 / PHP 8.2.12"),("Operating system","Windows desktop environment"),("Web server","XAMPP / local Laravel application"),("Database","MySQL - eventease database"),("Front end","Blade templates, Tailwind CSS, Vite"),("Browsers","Google Chrome / Microsoft Edge compatible web interface"),("Document generation","barryvdh/laravel-dompdf"),("Automated testing","PHPUnit through php artisan test"),("Test date","2 July 2026")]
    t=doc.add_table(rows=1,cols=2); t.style="Table Grid"; set_table_widths(t,[2,4.5])
    for c,v in enumerate(env[0]): set_cell(t.cell(0,c),v,True,WHITE,10,WD_ALIGN_PARAGRAPH.CENTER,fill=NAVY)
    for item in env[1:]:
        cells=t.add_row().cells; set_cell(cells[0],item[0],True,NAVY,9.5,fill=LIGHT); set_cell(cells[1],item[1],size=9.5)
    add_heading(doc,"Test Data",2)
    add_body(doc,"Controlled test data included seeded Admin, GM, Sales, Accounts, Operations and Customer accounts; events across multiple venues and time slots; client contact records; BEO distribution to Banquet, F&B and Engineering; payment types Deposit, LO, LOU, Partial and Full; KPI targets; and customer change requests.")
    add_heading(doc,"Execution Evidence",2)
    add_body(doc,"The final regression execution produced 13 passing tests and 50 assertions. Database migrations 000011-000014 ran successfully, Blade views compiled, Vite production assets built, scheduled report generation completed, and a timestamped MySQL backup was created.")
    page_break(doc)
    add_heading(doc,"3. Defect Summary",1)
    add_body(doc,"Eight defects were identified during development and regression testing. All were resolved and retested; no open defects remain.")
    defects=[("D-01","Major","Event creation failed because total_price column was missing","Migration added and verified"),("D-02","Major","/events/create returned 404 due to dynamic route order","Static route reordered and numeric constraint added"),("D-03","Major","Failed event creation left orphan client records","Client/event creation wrapped in a transaction"),("D-04","Major","BEO creation referenced missing special_notes field","Schema aligned with BEO model"),("D-05","Major","Operations could target another department readiness URL","Department ownership authorization added"),("D-06","Critical","Public registration allowed selection of privileged staff roles","Public signup forced to Customer role"),("D-07","Minor","Default User factory did not match custom user schema","Factory aligned with username/full_name/role fields"),("D-08","Minor","Date conflict comparison was database-dependent","Portable whereDate comparison added")]
    t=doc.add_table(rows=1,cols=4); t.style="Table Grid"; set_table_widths(t,[.65,.8,3.0,2.05])
    for c,v in enumerate(["ID","Severity","Defect","Resolution"]): set_cell(t.cell(0,c),v,True,WHITE,8.8,WD_ALIGN_PARAGRAPH.CENTER,fill=NAVY)
    for item in defects:
        cells=t.add_row().cells
        for c,v in enumerate(item): set_cell(cells[c],v,bold=(c==1),color=RED if v=="Critical" else INK,size=8.2,align=WD_ALIGN_PARAGRAPH.CENTER if c<2 else WD_ALIGN_PARAGRAPH.LEFT)
    add_heading(doc,"Severity Distribution",2)
    add_body(doc,"Critical: 1 resolved. Major: 5 resolved. Minor: 2 resolved. Open defects: 0. Regression testing confirmed that fixes did not break previously working modules.")
    page_break(doc)
    add_heading(doc,"4. Conclusion",1)
    add_body(doc,"The testing objectives were met. EventEase was validated against FR01-FR12, and all twelve documented functional cases passed. Automated regression testing also completed successfully with 13 tests and 50 assertions.")
    add_body(doc,"System readiness: READY FOR PROJECT DEMONSTRATION. Core workflows operate consistently across authentication, event management, BEO generation and distribution, calendar conflict prevention, payments, notifications, reporting, auditing, department readiness and customer access.","System readiness:")
    add_heading(doc,"Deployment Conditions",2)
    for text in ["Configure real SMTP credentials before demonstrating external email delivery.","Run the Laravel scheduler every minute so overdue reminders, daily reports and backups execute automatically.","Retain backups outside the application server and periodically test restoration.","Record the browser matrix and staging load-test evidence before claiming production availability and concurrency targets."]:
        p=doc.add_paragraph(style="List Bullet"); p.paragraph_format.space_after=Pt(5); set_font(p.add_run(text),11)
    add_heading(doc,"Approval",2)
    t=doc.add_table(rows=3,cols=2); t.style="Table Grid"; set_table_widths(t,[2,4.5])
    for r,(k,v) in enumerate([("Prepared by","Muhammad Hazim bin Hariri"),("Date","2 July 2026"),("Final status","Ready for project demonstration")]): set_cell(t.cell(r,0),k,True,NAVY,10,fill=LIGHT); set_cell(t.cell(r,1),v,size=10)
    path=OUT/"EventEase Test Report.docx"; doc.save(path); return path

def fill_fyp():
    src=r"C:\Users\TUF\Downloads\FYP CSC2854 S1 2026 2027 checked (2).docx"; doc=Document(src)
    personal=doc.tables[2]
    values={1:"MUHAMMAD HAZIM BIN HARIRI",2:"BCS2402-037",3:"DCS 6A [   ]   /   DCS 6B [ X ]   /   DCS 6C [   ]",4:"Pn. Nini Aniza Binti Zakaria"}
    for r,val in values.items(): set_cell(personal.cell(r,1),val,bold=(r in [1,2]),size=10)
    for p in doc.paragraphs:
        if p.text.strip().startswith("Signature:"):
            p.text="Signature: ______________________________    Date: 2 July 2026"; set_font(p.runs[0],10)
    doc.sections[-1].start_type = WD_SECTION.CONTINUOUS
    # Preserve official rubric and blank assessor marks.
    path=OUT/"EventEase Final Project Assessment.docx"; doc.save(path); return path

if __name__ == "__main__":
    print(build_test_report())
    print(fill_fyp())
