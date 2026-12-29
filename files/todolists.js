const form = document.querySelector('.ToDoLists form')

document.body.addEventListener('htmx:configRequest', function (event) {
  const { description, prompt } = event.detail.elt.dataset
  if (prompt === undefined) return

  const value = (window.prompt(prompt, description) || '').trim()
  if (!value) return event.preventDefault()

  event.detail.parameters.description = value
})

if (form) {
  const submitBtn = form.querySelector('button[type="submit"]')
  const textarea = form.querySelector('textarea')

  document.body.addEventListener('EVENT_TODOLISTS_REQUEST_HANDLED', function () {
    form.reset()
    textarea.style.height = '0'
    submitBtn.blur()
  })

  textarea.addEventListener('keypress', function (event) {
    if (event.key !== 'Enter' || event.shiftKey) return
    event.preventDefault()
    submitBtn.dispatchEvent(new MouseEvent('click'))
  })
}
