<?php
/**
 * Build DOCUMENTATION.docx from DOCUMENTATION.md (OOXML / ZipArchive).
 * Run: php scripts/build_documentation_docx.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$mdPath = $root . DIRECTORY_SEPARATOR . 'DOCUMENTATION.md';
$outPath = $root . DIRECTORY_SEPARATOR . 'DOCUMENTATION.docx';

if (!is_readable($mdPath)) {
    fwrite(STDERR, "Missing: {$mdPath}\n");
    exit(1);
}

$lines = preg_split('/\R/', file_get_contents($mdPath));

function w_esc(string $s): string
{
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

/** Half-points (Word w:sz) */
function sz_half(float $pt): int
{
    return (int) round($pt * 2);
}

function w_p(string $innerXml = ''): string
{
    return '<w:p>' . $innerXml . '</w:p>';
}

function w_r(string $text, array $rPr = []): string
{
    $pr = '';
    if ($rPr !== []) {
        $bits = '<w:rPr>';
        foreach ($rPr as $k => $v) {
            if ($k === 'bold') {
                $bits .= '<w:b/>';
            }
            if ($k === 'italic') {
                $bits .= '<w:i/>';
            }
            if ($k === 'size') {
                $bits .= '<w:sz w:val="' . (int) $v . '"/><w:szCs w:val="' . (int) $v . '"/>';
            }
            if ($k === 'color') {
                $bits .= '<w:color w:val="' . w_esc((string) $v) . '"/>';
            }
            if ($k === 'font') {
                $bits .= '<w:rFonts w:ascii="' . w_esc((string) $v) . '" w:hAnsi="' . w_esc((string) $v) . '"/>';
            }
        }
        $bits .= '</w:rPr>';
        $pr = $bits;
    }

    return '<w:r>' . $pr . '<w:t xml:space="preserve">' . w_esc($text) . '</w:t></w:r>';
}

function w_p_center(array $runsInner): string
{
    return w_p('<w:pPr><w:jc w:val="center"/></w:pPr>' . implode('', $runsInner));
}

function split_bold(string $text): array
{
    $parts = preg_split('/(\*\*.+?\*\*)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    return $parts === false ? [$text] : $parts;
}

function runs_from_text(string $text, int $sizeHalf = 22): string
{
    $out = '';
    foreach (split_bold($text) as $part) {
        if ($part === '') {
            continue;
        }
        if (preg_match('/^\*\*(.+)\*\*$/u', $part, $m)) {
            $out .= w_r($m[1], ['bold' => true, 'size' => $sizeHalf]);
        } elseif (preg_match('/^`([^`]+)`$/u', $part, $m)) {
            $out .= w_r($m[1], ['font' => 'Consolas', 'size' => 20]);
        } else {
            $out .= w_r($part, ['size' => $sizeHalf]);
        }
    }

    return $out;
}

$body = '';

// Title page (vertical space)
$body .= w_p('');
$body .= w_p('');
$body .= w_p('');
$body .= w_p_center([w_r('Complaint Hub', ['bold' => true, 'size' => sz_half(28), 'color' => '0D47A1'])]);
$body .= w_p_center([w_r('Campus Complaint Management System', ['bold' => true, 'size' => sz_half(16)])]);
$body .= w_p_center([w_r('Technical Documentation', ['italic' => true, 'size' => sz_half(14)])]);
$body .= w_p_center([w_r('Laravel (PHP) · Project Documentation', ['size' => sz_half(11)])]);
$body .= w_p_center([w_r('Document version 1.0', ['size' => sz_half(11)])]);
$body .= w_p('');
$body .= w_p_center([w_r('Prepared for academic / technical submission', ['size' => sz_half(10)])]);
$body .= w_p('<w:r><w:br w:type="page"/></w:r>');

// Find body start
$start = 0;
foreach ($lines as $i => $line) {
    if (str_starts_with($line, '## 1.')) {
        $start = $i;
        break;
    }
}

$inCode = false;
$codeBuf = [];

for ($i = $start, $n = count($lines); $i < $n; $i++) {
    $raw = $lines[$i];

    if ($inCode) {
        if (str_starts_with(trim($raw), '```')) {
            $inCode = false;
            $codeText = implode("\n", $codeBuf);
            $codeBuf = [];
            $body .= w_p('<w:pPr><w:ind w:left="360"/></w:pPr>' . w_r($codeText, ['font' => 'Consolas', 'size' => 18]));
        } else {
            $codeBuf[] = $raw;
        }
        continue;
    }

    if (str_starts_with(trim($raw), '```')) {
        $inCode = true;
        continue;
    }

    if (trim($raw) === '---') {
        continue;
    }

    if (str_starts_with($raw, '|')) {
        $block = [];
        for ($j = $i; $j < $n && str_starts_with($lines[$j], '|'); $j++) {
            $block[] = $lines[$j];
        }
        $i = $j - 1;

        $rows = [];
        foreach ($block as $rowLine) {
            $cells = array_map('trim', explode('|', trim($rowLine, '|')));
            $rows[] = $cells;
        }
        $dataRows = [];
        foreach ($rows as $ri => $row) {
            if ($ri === 1 && isset($row[0]) && preg_match('/^:?-+:?$/', str_replace(' ', '', $row[0]))) {
                continue;
            }
            $dataRows[] = $row;
        }
        if ($dataRows !== []) {
            $cols = max(array_map('count', $dataRows));
            $body .= '<w:tbl><w:tblPr><w:tblW w:w="5000" w:type="pct"/></w:tblPr>';
            foreach ($dataRows as $row) {
                $body .= '<w:tr>';
                for ($c = 0; $c < $cols; $c++) {
                    $cell = $row[$c] ?? '';
                    $body .= '<w:tc><w:tcPr><w:tcW w:w="2000" w:type="dxa"/></w:tcPr>' . w_p(runs_from_text($cell, 20)) . '</w:tc>';
                }
                $body .= '</w:tr>';
            }
            $body .= '</w:tbl>';
            $body .= w_p('');
        }
        continue;
    }

    if (str_starts_with($raw, '## ')) {
        $t = substr($raw, 3);
        $body .= w_p('<w:pPr><w:pStyle w:val="Heading1"/><w:spacing w:before="280" w:after="160"/></w:pPr>'
            . w_r($t, ['bold' => true, 'size' => sz_half(16)]));
        continue;
    }

    if (str_starts_with($raw, '### ')) {
        $t = substr($raw, 4);
        $body .= w_p('<w:pPr><w:pStyle w:val="Heading2"/><w:spacing w:before="200" w:after="120"/></w:pPr>'
            . w_r($t, ['bold' => true, 'size' => sz_half(13)]));
        continue;
    }

    if (preg_match('/^\d+\.\s+/u', trim($raw))) {
        $body .= w_p('<w:pPr><w:ind w:left="720" w:hanging="360"/><w:spacing w:after="80"/></w:pPr>'
            . runs_from_text(trim($raw)));
        continue;
    }

    if (str_starts_with(trim($raw), '- ') || (str_starts_with(trim($raw), '* ') && !str_starts_with(trim($raw), '**'))) {
        $t = substr(trim($raw), 2);
        $body .= w_p('<w:pPr><w:ind w:left="720" w:hanging="360"/><w:spacing w:after="60"/></w:pPr>'
            . w_r('• ', ['size' => 22]) . runs_from_text($t));
        continue;
    }

    $st = trim($raw);
    if ($st !== '' && $st[0] === '*' && str_ends_with($st, '*') && !str_starts_with($st, '**')) {
        $body .= w_p('<w:pPr><w:spacing w:after="160"/></w:pPr>' . w_r(trim($st, '*'), ['italic' => true, 'size' => 20]));
        continue;
    }

    if (trim($raw) === '') {
        $body .= w_p('');
        continue;
    }

    $body .= w_p('<w:pPr><w:spacing w:after="120" w:line="276" w:lineRule="auto"/></w:pPr>' . runs_from_text($raw));
}

$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
    . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    . '<w:body>' . $body . '<w:sectPr><w:pgSz w:w="12240" w:h="15840"/>'
    . '<w:pgMar w:top="1440" w:right="1584" w:bottom="1440" w:left="1584" w:header="708" w:footer="708" w:gutter="0"/>'
    . '</w:sectPr></w:body></w:document>';

$contentTypes = '<?xml version="1.0" encoding="UTF-8"?>'
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
    . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
    . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
    . '</Types>';

$rels = '<?xml version="1.0" encoding="UTF-8"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
    . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
    . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
    . '</Relationships>';

$docRels = '<?xml version="1.0" encoding="UTF-8"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"></Relationships>';

$core = '<?xml version="1.0" encoding="UTF-8"?>'
    . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
    . 'xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" '
    . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
    . '<dc:title>Complaint Hub — Documentation</dc:title>'
    . '<dc:creator>Complaint Hub Project</dc:creator>'
    . '<cp:lastModifiedBy>Documentation Builder</cp:lastModifiedBy>'
    . '<dcterms:created xsi:type="dcterms:W3CDTF">' . gmdate('Y-m-d\TH:i:s\Z') . '</dcterms:created>'
    . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . gmdate('Y-m-d\TH:i:s\Z') . '</dcterms:modified>'
    . '</cp:coreProperties>';

$app = '<?xml version="1.0" encoding="UTF-8"?>'
    . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties">'
    . '<Application>PHP ZipArchive</Application></Properties>';

$zip = new ZipArchive();
if ($zip->open($outPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Cannot write: {$outPath}\n");
    exit(1);
}

$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('_rels/.rels', $rels);
$zip->addFromString('word/_rels/document.xml.rels', $docRels);
$zip->addFromString('word/document.xml', $documentXml);
$zip->addFromString('docProps/core.xml', $core);
$zip->addFromString('docProps/app.xml', $app);
$zip->close();

echo "Wrote: {$outPath}\n";
