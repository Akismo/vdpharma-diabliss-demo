import sharp from 'sharp';
import { mkdir } from 'node:fs/promises';

const svg = `
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800" viewBox="0 0 800 800">
  <rect width="800" height="800" fill="#E8F3FA"/>
  <rect x="60" y="60" width="680" height="680" rx="36" fill="none" stroke="#167FC0" stroke-opacity="0.25" stroke-width="3" stroke-dasharray="14 14"/>
  <g fill="none" stroke="#14285B" stroke-opacity="0.35" stroke-width="10" stroke-linecap="round" stroke-linejoin="round">
    <rect x="300" y="270" width="200" height="260" rx="18"/>
    <path d="M330 340h140M330 390h140M330 440h90"/>
  </g>
  <text x="400" y="640" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-size="34" fill="#14285B">Photo produit à venir</text>
  <text x="400" y="686" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" fill="#167FC0">Diabliss — Vert Distribution SARL.U</text>
</svg>`;

await mkdir('public/images/source', { recursive: true });
await sharp(Buffer.from(svg)).webp({ quality: 82 }).toFile('public/images/source/placeholder.webp');
console.log('placeholder generated');
