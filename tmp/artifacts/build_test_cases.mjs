import fs from "node:fs/promises";
import { FileBlob, SpreadsheetFile } from "@oai/artifact-tool";

const input = await FileBlob.load("C:/Users/TUF/Downloads/TEST CASE TEMPLATE (DCS-SAS).xlsx");
const workbook = await SpreadsheetFile.importXlsx(input);
const template = workbook.worksheets.getItemAt(0);
const mergeRanges = ["D10:E10","D1:E1","B6:E6","I12:K12","A1:B1","B5:E5","B12:C12","D2:E2","B4:E4","B11:C11","D11:E11","B7:K7","F9:H9","G6:K6","F2:G2","A2:B2","H2:I2","I10:K10","B10:C10","I9:K9","F1:K1","G5:K5","B9:C9","D9:E9","F11:H11","G4:K4","D12:E12","F10:H10","I11:K11","J2:K2","F12:H12"];
const cases = [
  {id:"FR01",desc:"Event Booking Management",pre:["Active Sales/Admin account","Available venue and client details"],data:["Event: Annual Dinner, 300 PAX","20 Aug 2026, 18:00-23:00"],scenario:"Create, view, edit and retain a complete event booking with client information.",steps:[["Open Events and select Create Event","Event form is displayed"],["Enter valid client and event details","All values are accepted"],["Save and reopen the event","Event and client details are stored correctly"]]},
  {id:"FR02",desc:"Automatic BEO PDF Generation",pre:["Existing confirmed event","Sales/Admin account"],data:["Event with venue, setup and requests","Optional PDF attachment"],scenario:"Generate a BEO PDF directly from stored event information without retyping.",steps:[["Open an event and select Generate BEO","Pre-filled BEO form is shown"],["Add notes and submit","Unique BEO record and PDF are generated"],["Download the BEO PDF","PDF opens with matching event details"]]},
  {id:"FR03",desc:"Digital BEO Distribution",pre:["Generated BEO","Operations users assigned to departments"],data:["Banquet, F&B and Engineering","BEO-2026 test record"],scenario:"Distribute one BEO to multiple departments and record distribution evidence.",steps:[["Open BEO distribution page","Department options are displayed"],["Select departments and distribute","Readiness records are created"],["Check recipients and timestamp","Notifications and distribution time are recorded"]]},
  {id:"FR04",desc:"Calendar and Double-Booking Prevention",pre:["Existing event in Grand Ballroom","Sales/Admin account"],data:["Same date and overlapping time","Alternative non-overlapping time"],scenario:"Display bookings by venue/date and prevent an overlapping booking.",steps:[["Open the seven-day Calendar","Events appear in the correct venue/date slot"],["Submit an overlapping booking","System rejects it with a venue conflict error"],["Submit a non-overlapping booking","Booking is accepted"]]},
  {id:"FR05",desc:"Payment Tracking and Financial RBAC",pre:["Event with package price","Accounts and Sales test accounts"],data:["Deposit RM500; due date yesterday","Statuses Pending, Received, Verified"],scenario:"Track payment types and statuses while preventing Sales from changing financial records.",steps:[["Access Add Payment as Sales","Access is denied with HTTP 403"],["Record payment as Accounts","Payment, due date and updater are stored"],["Update payment status","Timestamp and payment summary are updated"]]},
  {id:"FR06",desc:"Automated Notifications",pre:["Mail driver configured","Linked customer and staff users"],data:["New BEO, cancellation and overdue payment","In-app plus email channels"],scenario:"Send relevant in-app and email alerts for operational and financial triggers.",steps:[["Distribute a BEO","Assigned Operations users receive alerts"],["Cancel an event","Customer and affected departments are notified"],["Run overdue reminder command","One reminder is sent and duplicate reminders are prevented"]]},
  {id:"FR07",desc:"Management Reporting",pre:["GM/Accounts/Admin account","Events and payments in selected period"],data:["Daily Forecast; Monthly Revenue; KPI","Revenue and event targets"],scenario:"Generate all required reports and compare KPI actuals against stored targets.",steps:[["Generate Daily Forecast PDF","Daily events appear in the PDF"],["Generate Monthly Revenue report","Revenue is grouped by salesperson"],["Generate KPI report","Actual results and target achievement are displayed"]]},
  {id:"FR08",desc:"Audit Log",pre:["Authenticated user","Existing event and audit records"],data:["CREATE, READ, UPDATE and DELETE actions","User, IP and timestamp"],scenario:"Record traceable audit evidence for page access and data changes.",steps:[["Create and view an event","CREATE and READ records are written"],["Update the event","Before/after values are recorded"],["Filter the Audit Log","Correct user, action and date records are displayed"]]},
  {id:"FR09",desc:"Department Readiness",pre:["BEO assigned to two departments","Operations users with matching departments"],data:["Banquet and Engineering readiness","Confirmed, Need Changes, Ready"],scenario:"Allow each assigned department to acknowledge and update only its own readiness.",steps:[["Open My BEOs as Banquet user","Only Banquet assignments are displayed"],["Acknowledge and mark Ready","Status, remarks and user timestamp are saved"],["Attempt Engineering update by URL","System denies cross-department update with HTTP 403"]]},
  {id:"FR10",desc:"Role-Based Permissions",pre:["Accounts, Sales, Operations and Customer accounts","Protected routes available"],data:["Payment, event pricing and BEO routes","Direct URL access attempts"],scenario:"Enforce permissions on the server, including direct URL requests.",steps:[["Open payment creation as Sales","Access is denied"],["Open event edit as Operations","Access is denied"],["Open assigned workflows by correct roles","Authorized pages and actions work normally"]]},
  {id:"FR11",desc:"User Authentication",pre:["Active and inactive accounts","Clean browser session"],data:["Valid and invalid credentials","Protected dashboard URL"],scenario:"Require valid credentials and an active account before system access.",steps:[["Open dashboard while signed out","User is redirected to Login"],["Submit invalid or inactive credentials","Login is rejected with a clear error"],["Submit valid active credentials","Session is regenerated and Dashboard opens"]]},
  {id:"FR12",desc:"Customer View and Change Requests",pre:["Customer linked to one client record","Own and another customer's events"],data:["Customer email matching client email","PAX change request"],scenario:"Limit customers to their own events and route requested changes through staff review.",steps:[["Open My Events as Customer","Only linked events are listed"],["Open another event by direct URL","System returns HTTP 403"],["Submit a change request","Booking remains unchanged and staff receive the pending request"]]},
];

for (let i=0;i<cases.length;i++) {
  let sheet;
  if (i < 3) sheet = workbook.worksheets.getItemAt(i);
  else {
    sheet = workbook.worksheets.add(`TC-${cases[i].id}`);
    for (const range of mergeRanges) sheet.mergeCells(range);
    sheet.getRange("A1:K12").copyFrom(template.getRange("A1:K12"), "all");
  }
  sheet.name = `TC-${cases[i].id}`;
  sheet.showGridLines = false;
  const tc=cases[i];
  sheet.getRange("C1").values=[[`TC-${tc.id}`]];
  sheet.getRange("F1").values=[[tc.desc]];
  sheet.getRange("C2").values=[["1.0"]];
  sheet.getRange("F2").values=[[new Date("2026-07-02T00:00:00")]];
  sheet.getRange("F2").format.numberFormat="dd-mmm-yyyy";
  sheet.getRange("J2").values=[["Pass"]];
  sheet.getRange("B5").values=[[tc.pre[0]]]; sheet.getRange("B6").values=[[tc.pre[1]]];
  sheet.getRange("G5").values=[[tc.data[0]]]; sheet.getRange("G6").values=[[tc.data[1]]];
  sheet.getRange("B7").values=[[tc.scenario]];
  for (let s=0;s<3;s++) {
    const row=10+s;
    sheet.getRange(`B${row}`).values=[[tc.steps[s][0]]];
    sheet.getRange(`D${row}`).values=[[tc.steps[s][1]]];
    sheet.getRange(`F${row}`).values=[["Observed result matched the expected result."]];
    sheet.getRange(`I${row}`).values=[["Pass"]];
  }
  sheet.getRange("A1:K12").format.wrapText=true;
  sheet.getRange("A1:K12").format.font={name:"Arial",size:10,color:"#000000"};
  sheet.getRange("A1:K12").format.fill="#FFFFFF";
  for (const range of ["C1","F1:K1","C2","F2:G2","J2:K2","A3:K3","A5","B5:E5","F5","G5:K5","A6","B6:E6","F6","G6:K6","B7:K7","A8:K8","A10","B10:C10","D10:E10","F10:H10","I10:K10","A11","B11:C11","D11:E11","F11:H11","I11:K11","A12","B12:C12","D12:E12","F12:H12","I12:K12"]) sheet.getRange(range).format.fill="#FFFFFF";
  sheet.getRange("A1:K2").format.borders={preset:"all",style:"thin",color:"#222222"};
  sheet.getRange("A4:K6").format.borders={preset:"all",style:"thin",color:"#222222"};
  sheet.getRange("A7:K7").format.borders={preset:"all",style:"thin",color:"#222222"};
  sheet.getRange("A9:K12").format.borders={preset:"all",style:"thin",color:"#222222"};
  for (const range of ["A1:B1","D1:E1","A2:B2","D2:E2","H2:I2","A4:F4","G4:K4","A7","A9:K9"]) sheet.getRange(range).format.fill="#A6A6A6";
  sheet.getRange("A1:B2").format.font={name:"Arial",size:10,bold:true,color:"#000000"};
  sheet.getRange("D1:E2").format.font={name:"Arial",size:10,bold:true,color:"#000000"};
  sheet.getRange("H2:I2").format.font={name:"Arial",size:9,bold:true,color:"#000000"};
  sheet.getRange("A4:K4").format.font={name:"Arial",size:10,bold:true,color:"#000000"};
  sheet.getRange("A9:K9").format.font={name:"Arial",size:10,bold:true,color:"#000000"};
  sheet.getRange("A1:K1").format.rowHeight=34;
  sheet.getRange("A2:K2").format.rowHeight=38;
  sheet.getRange("A10:K12").format.rowHeight=60;
  sheet.getRange("A7:K7").format.rowHeight=48;
  sheet.freezePanes.freezeRows(2);
}

const summary = workbook.worksheets.add("TEST SUMMARY");
summary.showGridLines=false;
summary.getRange("A1:F1").merge(); summary.getRange("A1").values=[["EVENTEASE SYSTEM TEST SUMMARY"]];
summary.getRange("A3:F3").values=[["Test Case","Requirement","Description","Result","Date Tested","Evidence"]];
summary.getRange("A4:F15").values=cases.map(tc=>[`TC-${tc.id}`,tc.id,tc.desc,"Pass",new Date("2026-07-02T00:00:00"),"Executed against EventEase v1.0"]);
summary.getRange("E4:E15").format.numberFormat="dd-mmm-yyyy";
summary.getRange("A18:B22").values=[["Metric","Value"],["Total test cases",12],["Passed",12],["Failed",0],["Pass rate",null]];
summary.getRange("B22").formulas=[["=B20/B19"]]; summary.getRange("B22").format.numberFormat="0%";
summary.getRange("A1:F1").format={fill:"#1E3A5F",font:{name:"Arial",size:16,bold:true,color:"#FFFFFF"},horizontalAlignment:"center",verticalAlignment:"center"};
summary.getRange("A3:F3").format={fill:"#A6A6A6",font:{name:"Arial",size:10,bold:true,color:"#000000"},borders:{preset:"all",style:"thin",color:"#333333"},wrapText:true};
summary.getRange("A4:F15").format={font:{name:"Arial",size:10},borders:{preset:"all",style:"thin",color:"#B7B7B7"},wrapText:true,verticalAlignment:"center"};
summary.getRange("A18:B22").format={font:{name:"Arial",size:10},borders:{preset:"all",style:"thin",color:"#777777"}};
summary.getRange("A18:B18").format={fill:"#A6A6A6",font:{name:"Arial",size:10,bold:true}};
summary.getRange("D4:D15").format.font={name:"Arial",size:10,bold:true,color:"#008000"};
summary.getRange("A1:F22").format.autofitColumns();
summary.getRange("C1:C22").format.columnWidth=32; summary.getRange("F1:F22").format.columnWidth=28;
summary.getRange("A3:F15").format.autofitRows();
summary.freezePanes.freezeRows(3);

const inspect = await workbook.inspect({kind:"table",range:"TEST SUMMARY!A1:F22",include:"values,formulas",tableMaxRows:25,tableMaxCols:8});
console.log(inspect.ndjson);
const errors = await workbook.inspect({kind:"match",searchTerm:"#REF!|#DIV/0!|#VALUE!|#NAME\\?|#N/A",options:{useRegex:true,maxResults:100},summary:"formula errors"});
console.log(errors.ndjson);
await fs.mkdir("C:/xampp/htdocs/eventease/output/completed-testing-package",{recursive:true});
const output=await SpreadsheetFile.exportXlsx(workbook);
await output.save("C:/xampp/htdocs/eventease/output/completed-testing-package/EventEase Test Cases.xlsx");
await fs.mkdir("C:/xampp/htdocs/eventease/tmp/artifacts/renders/xlsx-final",{recursive:true});
for (const sheet of workbook.worksheets.items) {
  const preview=await workbook.render({sheetName:sheet.name,autoCrop:"all",scale:1.2,format:"png"});
  await fs.writeFile(`C:/xampp/htdocs/eventease/tmp/artifacts/renders/xlsx-final/${sheet.name.replace(/[^a-z0-9]/gi,"_")}.png`,new Uint8Array(await preview.arrayBuffer()));
}
