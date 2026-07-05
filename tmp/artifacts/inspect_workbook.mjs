import fs from "node:fs/promises";
import { FileBlob, SpreadsheetFile } from "@oai/artifact-tool";

const input = await FileBlob.load("C:/Users/TUF/Downloads/TEST CASE TEMPLATE (DCS-SAS).xlsx");
const workbook = await SpreadsheetFile.importXlsx(input);
const summary = await workbook.inspect({ kind: "workbook,sheet,table", maxChars: 12000, tableMaxRows: 25, tableMaxCols: 15, tableMaxCellChars: 200 });
console.log(summary.ndjson);
await fs.mkdir("C:/xampp/htdocs/eventease/tmp/artifacts/renders/xlsx-source", { recursive: true });
for (const sheet of workbook.worksheets.items) {
  const preview = await workbook.render({ sheetName: sheet.name, autoCrop: "all", scale: 1.5, format: "png" });
  await fs.writeFile(`C:/xampp/htdocs/eventease/tmp/artifacts/renders/xlsx-source/${sheet.name.replace(/[^a-z0-9]/gi,"_")}.png`, new Uint8Array(await preview.arrayBuffer()));
}
