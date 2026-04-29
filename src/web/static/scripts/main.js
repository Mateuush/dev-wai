const url = new URL(window.location);
url.searchParams.delete('selectedImages');
url.searchParams.delete('deleteAll');
url.searchParams.delete('page');
history.pushState({}, '', url);
