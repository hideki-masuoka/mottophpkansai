import type { HomePagePayload } from '../types';

export function readInitialData(doc: Document = document): HomePagePayload {
  const el = doc.getElementById('initial-data');
  if (!el || !el.textContent) {
    throw new Error('Missing #initial-data JSON payload element.');
  }

  return JSON.parse(el.textContent) as HomePagePayload;
}
