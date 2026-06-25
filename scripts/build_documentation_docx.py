#!/usr/bin/env python3
"""
Build DOCUMENTATION.docx from DOCUMENTATION.md with title page and Word styles.
Requires: pip install python-docx
"""
from __future__ import annotations

import re
import sys
from pathlib import Path

try:
    from docx import Document
    from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_BREAK, WD_LINE_SPACING
    from docx.oxml.ns import qn
    from docx.shared import Inches, Pt, RGBColor
except ImportError:
    print("Install python-docx: pip install python-docx", file=sys.stderr)
    sys.exit(1)


def set_document_margins(document: Document) -> None:
    sec = document.sections[0]
    sec.top_margin = Inches(1)
    sec.bottom_margin = Inches(1)
    sec.left_margin = Inches(1.1)
    sec.right_margin = Inches(1.1)


def add_title_page(document: Document) -> None:
    """Professional title page (centered)."""
    for _ in range(6):
        document.add_paragraph()

    p = document.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run("Complaint Hub")
    run.bold = True
    run.font.size = Pt(28)
    run.font.color.rgb = RGBColor(0x0D, 0x47, 0xA1)

    p2 = document.add_paragraph()
    p2.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r2 = p2.add_run("Campus Complaint Management System")
    r2.font.size = Pt(16)
    r2.bold = True

    p3 = document.add_paragraph()
    p3.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r3 = p3.add_run("Technical Documentation")
    r3.font.size = Pt(14)
    r3.font.italic = True

    p4 = document.add_paragraph()
    p4.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r4 = p4.add_run("Laravel (PHP) · Project Documentation")
    r4.font.size = Pt(11)

    p5 = document.add_paragraph()
    p5.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r5 = p5.add_run("Document version 1.0")
    r5.font.size = Pt(11)

    document.add_paragraph()
    p6 = document.add_paragraph()
    p6.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p6.add_run("Prepared for academic / technical submission").font.size = Pt(10)

    document.add_paragraph().add_run().add_break(WD_BREAK.PAGE)


def add_runs_with_bold(paragraph, text: str) -> None:
    parts = re.split(r"(\*\*.+?\*\*|`[^`]+`)", text)
    for part in parts:
        if not part:
            continue
        if part.startswith("**") and part.endswith("**") and len(part) > 4:
            paragraph.add_run(part[2:-2]).bold = True
        elif part.startswith("`") and part.endswith("`") and len(part) > 2:
            run = paragraph.add_run(part[1:-1])
            run.font.name = "Consolas"
            run._element.rPr.rFonts.set(qn("w:eastAsia"), "Consolas")
            run.font.size = Pt(10)
        else:
            paragraph.add_run(part)


def add_body_paragraph(document: Document, text: str) -> None:
    text = text.strip()
    if not text:
        document.add_paragraph()
        return
    p = document.add_paragraph()
    p.paragraph_format.space_after = Pt(6)
    p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.MULTIPLE
    p.paragraph_format.line_spacing = 1.15
    add_runs_with_bold(p, text)


def add_table_from_lines(document: Document, lines: list[str]) -> None:
    rows_raw: list[list[str]] = []
    for line in lines:
        line = line.rstrip()
        if not line.startswith("|"):
            break
        cells = [c.strip() for c in line.strip("|").split("|")]
        rows_raw.append(cells)

    data_rows: list[list[str]] = []
    for idx, row in enumerate(rows_raw):
        if idx == 1 and row and all(re.match(r"^:?-+:?$", c.replace(" ", "")) for c in row if c):
            continue
        data_rows.append(row)

    if not data_rows:
        return

    ncols = max(len(r) for r in data_rows)
    table = document.add_table(rows=len(data_rows), cols=ncols)
    table.style = "Table Grid"
    for ri, row in enumerate(data_rows):
        for ci in range(ncols):
            cell = table.rows[ri].cells[ci]
            cell.text = ""
            p = cell.paragraphs[0]
            txt = row[ci] if ci < len(row) else ""
            add_runs_with_bold(p, txt)


def parse_markdown_to_docx(md_path: Path, out_path: Path) -> None:
    lines = md_path.read_text(encoding="utf-8").splitlines()

    document = Document()
    set_document_margins(document)
    add_title_page(document)

    # Body starts at first major section (avoid duplicating title block from MD)
    start_idx = 0
    for idx, line in enumerate(lines):
        if line.startswith("## 1."):
            start_idx = idx
            break

    i = start_idx
    in_code = False
    code_buf: list[str] = []

    while i < len(lines):
        raw = lines[i]

        if in_code:
            if raw.strip().startswith("```"):
                in_code = False
                p = document.add_paragraph()
                run = p.add_run("\n".join(code_buf))
                run.font.name = "Consolas"
                run._element.rPr.rFonts.set(qn("w:eastAsia"), "Consolas")
                run.font.size = Pt(9)
                p.paragraph_format.left_indent = Inches(0.25)
                p.paragraph_format.space_after = Pt(8)
                code_buf = []
            else:
                code_buf.append(raw)
            i += 1
            continue

        if raw.strip().startswith("```"):
            in_code = True
            i += 1
            continue

        if raw.strip() == "---":
            i += 1
            continue

        if raw.startswith("|"):
            block: list[str] = []
            j = i
            while j < len(lines) and lines[j].strip().startswith("|"):
                block.append(lines[j])
                j += 1
            add_table_from_lines(document, block)
            i = j
            continue

        if raw.startswith("## "):
            h = document.add_heading(raw[3:].strip(), level=1)
            h.paragraph_format.space_before = Pt(14)
            h.paragraph_format.space_after = Pt(8)
            h.paragraph_format.line_spacing_rule = WD_LINE_SPACING.MULTIPLE
            h.paragraph_format.line_spacing = 1.2
            i += 1
            continue

        if raw.startswith("### "):
            h = document.add_heading(raw[4:].strip(), level=2)
            h.paragraph_format.space_before = Pt(10)
            h.paragraph_format.space_after = Pt(6)
            h.paragraph_format.line_spacing_rule = WD_LINE_SPACING.MULTIPLE
            h.paragraph_format.line_spacing = 1.15
            i += 1
            continue

        if raw.startswith("# ") and not raw.startswith("##"):
            i += 1
            continue

        if re.match(r"^\d+\.\s+", raw.strip()):
            num_text = re.sub(r"^\d+\.\s+", "", raw.strip())
            p = document.add_paragraph(style="List Number")
            p.paragraph_format.space_after = Pt(4)
            p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.MULTIPLE
            p.paragraph_format.line_spacing = 1.15
            add_runs_with_bold(p, num_text)
            i += 1
            continue

        if raw.strip().startswith(("- ", "* ")):
            bullet_text = raw.strip()[2:].strip()
            p = document.add_paragraph(style="List Bullet")
            p.paragraph_format.space_after = Pt(3)
            p.paragraph_format.line_spacing_rule = WD_LINE_SPACING.MULTIPLE
            p.paragraph_format.line_spacing = 1.15
            add_runs_with_bold(p, bullet_text)
            i += 1
            continue

        st = raw.strip()
        if st.startswith("*") and st.endswith("*") and not st.startswith("**"):
            p = document.add_paragraph()
            r = p.add_run(st.strip("*").strip())
            r.italic = True
            r.font.size = Pt(10)
            p.paragraph_format.space_after = Pt(8)
            i += 1
            continue

        if not raw.strip():
            document.add_paragraph()
            i += 1
            continue

        add_body_paragraph(document, raw)
        i += 1

    out_path.parent.mkdir(parents=True, exist_ok=True)
    document.save(str(out_path))
    print(f"Wrote: {out_path}")


def main() -> None:
    root = Path(__file__).resolve().parent.parent
    md = root / "DOCUMENTATION.md"
    out = root / "DOCUMENTATION.docx"
    if not md.is_file():
        print(f"Missing: {md}", file=sys.stderr)
        sys.exit(1)
    parse_markdown_to_docx(md, out)


if __name__ == "__main__":
    main()
