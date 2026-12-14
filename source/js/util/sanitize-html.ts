import DOMPurify from 'dompurify'

/**
 * Sanitize editor-provided HTML (e.g. ACF WYSIWYG fields passed via phrases)
 * before it is rendered with dangerouslySetInnerHTML.
 */
export const sanitizeHtml = (html: string): string =>
  DOMPurify.sanitize(html, { ADD_ATTR: ['target'] })
