function applyFilter(filter) {
  const urlParams = new URLSearchParams(window.location.search);
  urlParams.set("filter", filter);
  window.location.search = urlParams.toString();
}
