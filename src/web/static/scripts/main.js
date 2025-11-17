const url = new URL(window.location);
url.searchParams.delete('selectedImages');
url.searchParams.delete('deleteAll');
for (const key of Array.from(url.searchParams.keys())) {
  if (key.startsWith('qc_')) {
    url.searchParams.delete(key);
  }
}
history.pushState({}, '', url);
