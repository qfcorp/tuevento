# Manual de TuEvento (por módulo)

Versión con capturas: [Manual_TuEvento.pdf](Manual_TuEvento.pdf). Las capturas están en [manual/capturas](manual/capturas) y salen del local de ejemplo «Quinta Demo Tukanec».
Para regenerar todo (base de ejemplo, capturas y PDF): `bash docs/manual/generar/generar.sh`.
Ayuda: WhatsApp 098 366 2181 · info@tukansoftware.com · tukansoftware.com · grupo de ayuda en Telegram: https://t.me/+dQfU0W9yvo85MzRh

Cada parte dice si es de la **base** (la tienen todos) o de un **módulo** (se enciende en Mi plan). Si un módulo no está en tu plan, su pantalla dice «Este módulo no está en tu plan». Apagar un módulo nunca borra datos.

---

## 1. Qué es TuEvento y cómo se arma
Sistema para salones de eventos, quintas y haciendas de Ecuador. Celular, tablet o computadora, sin instalar nada.
- **Base:** calendario sin doble reserva y próximos sábados, eventos con estados, seguimiento, tareas y lista de espera, clientes, espacios y fechas cerradas, catálogo, cotizaciones (IVA, descuento, versiones, PDF con QR y enlace para aceptar), plan de pagos, recibos y comprobantes, mensajes de WhatsApp del día, página pública, reportes básicos, usuarios con cargos, app instalable.
- **Módulos:** Paquetes y simulador · Contratos con firma · Portal del cliente · Cobros en línea (Payphone) · Formulario, extras y encuesta · Día del evento · Invitados con QR · Plano del salón · Mobiliario y menaje · Boda en vivo · Proveedores y compras · Portal del proveedor · Incidencias y puntaje · Metas y reportes avanzados · Avisos por Telegram · Exportar a Excel y Google Calendar · **Asistente IA** (incluido en Completo; en Básico se pide aparte y no cuenta entre los 3 que eliges).
- **Planes:** **Básico** (la base + **3 módulos que tú eliges**; 1 espacio, 2 usuarios) y **Completo** (todos los módulos, con el **Asistente IA** incluido, sin límite de espacios ni de usuarios). Si necesitas más módulos en el Básico, se suman a tu plan. Tukán cotiza por WhatsApp.

## 2. Entrar y la pantalla de Inicio (base)
- Correo y contraseña → **Entrar**. La primera vez, cambia la contraseña temporal en **Mi cuenta**. Sin cuenta: **Solicitar demo**.
- **App de Android** (Google Play, «TuEvento»): el mismo correo y la misma contraseña, a pantalla completa. En la app no se ven precios ni pagos del plan de TuEvento (Mi plan muestra solo el plan y los módulos); lo que cobras a tus clientes funciona igual.
- **App de iPhone** («TuEvento»): el mismo correo y la misma contraseña. Igual que en Android, en la app no se ven precios ni pagos del plan de TuEvento: Mi plan muestra solo tu plan, su fecha y tus módulos; lo que cobras a tus clientes funciona igual. Tampoco se puede pedir una demo ni crear una cuenta desde la app (las cuentas las crea Tukán), no se descargan los PDF del manual, no aparece la palabra «demo» ni el «periodo de prueba», y en el menú está «Borrar mi cuenta», que explica cómo pedir que se borre la cuenta escribiendo a info@tukansoftware.com.
- **Menú → Mi cuenta → Borrar mi cuenta**: abre un correo listo para pedir que se borre la cuenta y sus datos (máximo 15 días). Detalle en la política de privacidad.
- Menú: a la izquierda en la computadora, con todas las secciones a la vista y agrupadas (Principal, Ventas, Dinero, Operación, Configuración) y «Buscar evento o cliente…» arriba; en el celular se abre con el botón ☰ de arriba a la izquierda. En la barra de arriba: el nombre del local, tu nombre (lleva a Mi cuenta) y Salir.
- **Primeros pasos:** completa los datos del negocio, sube tu logo, revisa espacios y precios, crea tu primer evento, conecta Telegram. **Ya sé usarlo, ocultar**.
- Inicio: cifras del mes, vencido por cobrar, comprobantes por revisar, pagos a proveedores, consultas sin atender, meta del mes, próximos 7 días, avisos, seguimientos de hoy, tareas, cuotas y consultas por atender.

![Inicio](manual/capturas/02_inicio_compu.png)

## 3. Tu equipo: qué ve cada cargo (base)
| Cargo | Puede | No ve |
|---|---|---|
| Dueño | Todo, incluida la ganancia, configuración, usuarios, metas y Mi plan | — |
| Administrador (hasta 4) | Lo mismo que el dueño: menú, usuarios, configuración, Mi plan, metas y dinero. Crea, cambia y desactiva a otros administradores y usuarios. **No cuentan** en el límite de usuarios del plan | No puede cambiar ni desactivar al dueño, ni a sí mismo |
| Vendedor | Consultas, cotizaciones, contratos, cobros, clientes, catálogo, proveedores, reportes | Configuración, usuarios, Mi plan, metas, ganancia |
| Coordinador | El día del evento: cronograma, personal, proveedores, invitados, mobiliario, plano, formulario | Cobros, cotización, contrato y pagos |
| Solo consulta | Ve todo | No cambia nada |

**Menú → Usuarios** (dueño o administrador) **→ Agregar a alguien** (nombre, correo, celular, ¿Qué va a hacer?: **Administrador (mismos permisos que el dueño)**, Vendedor, Coordinador o Solo consulta) → **Crear usuario** → contraseña temporal por WhatsApp. **Cambiar**, **Nueva contraseña**, **Desactivar**. **Mi cuenta**: datos, contraseña y Telegram (módulo).

- **Administradores:** hasta 4 además del dueño; arriba dice «Administradores: 2 de 4». Un quinto (al crear o activar) muestra «Puede tener hasta 4 administradores además del dueño». No cuentan en el límite de usuarios del plan (el dueño sí cuenta); si un administrador pasa a otro cargo, empieza a contar.
- **Solo del dueño:** ser la cuenta registrada en Tukán (contacto del negocio en el Panel Tukán Central y «Nueva clave del dueño» desde Tukán). Nadie, ni un administrador, cambia ni desactiva al dueño; nadie se cambia el cargo ni se desactiva a sí mismo.
- En este manual, «solo el dueño» vale también para los administradores.

![Usuarios](manual/capturas/32_usuarios.png)

## 4. Configuración (base, dueño y administradores)
Pestañas **Negocio** (datos, WhatsApp, reseña de Google, color, logo), **Reglas** (IVA, validez de la cotización, días de retención, % de reserva, número de pagos, días del saldo, garantía, hora máxima, montaje/desmontaje, invitados por mesero, comisión, condiciones), **Cobros en línea** (transferencia, DeUna y claves de Payphone), **Página pública** (enlace y QR), **Tareas** (lista de cada evento), **Google Calendar** (módulo Exportar) y **Más**.

## 5. Espacios, fechas cerradas y planos
- **Menú → Espacios → Nuevo espacio:** nombre, alquiler, capacidad sentados y de pie, descripción, color, foto. Un espacio nunca se vende dos veces a la misma hora.
- **Fechas cerradas:** fecha, todo el local o un espacio, motivo → **Cerrar fecha** / **Abrir**.
- **Planos del salón** (módulo): **Nueva distribución** vacía, de boda/quince o corporativa.

## 6. Catálogo, paquetes y extras
- **Catálogo y precios → + Agregar producto:** categoría, cómo **Se cobra** (persona, evento, hora, unidad), **Precio al cliente**, **Lo que te cuesta** → **Agregar al catálogo**. Subir precios en bloque.
- **Paquetes** (módulo): **+ Crear paquete**, **Duplicar**, **¿Cuánto sale?**
- **Extras del portal** (módulo Formulario, extras y encuesta): qué puede pedir el cliente solo.

## 7. Calendario y evento nuevo (base)
- Calendario por mes y espacio, **Próximos sábados**, tocar un día para ver qué está libre.
- **Nuevo evento:** Cliente (nuevo o registrado, ¿Cómo nos conoció?), Evento (¿Qué celebran?, fecha, horas, invitados, montaje, espacios), Venta (presupuesto, vendedor, notas) → **Crear evento**. Nace como Consulta.
- Estados: Consulta → Cotizado (fecha retenida) → Separado (pagó la reserva, bloqueado) → Confirmado (contrato firmado) → Realizado; Perdido / Cancelado con motivo.
- Fecha ya separada: **Guardarlo igual como consulta** = lista de espera. **Eventos**: lista y **Tablero de ventas**.

![Calendario](manual/capturas/04_calendario.png)

## 8. Un evento por dentro
Pestañas Resumen, Cotización, Contrato, Pagos, Día del evento, Invitados, Formulario y extras, Plano (las de módulos apagados no salen). En el Resumen: estado, datos, cliente, menú y detalles, tareas, dinero, cotización y contrato, portal del cliente, **Coordinador del día → Asignar**, seguimiento, **Copiar a otra fecha**, historial.

## 9. Seguimiento, clientes y mensajes (base)
- **Seguimiento:** atrasadas, para hoy, próximos 7 días (Hecho, WhatsApp, Llamar, Reagendar), consultas sin atender, cotizaciones sin respuesta, fechas retenidas que vencen.
- **Mensajes por WhatsApp:** cuotas, lista de invitados, formularios sin llenar, contratos, encuesta… **Enviar por WhatsApp** y **✓ Marcar como enviado**.
- **Clientes:** ficha con eventos, contratado, pagado y deuda. **Página pública:** las consultas entran solas como Consulta.

## 10. La cotización (base)
1. Pestaña Cotización → **Desde un paquete** o **En blanco** → **Crear cotización**.
2. Ajusta líneas, **Agregar del catálogo**, **Agregar un paquete completo**, descuento → **Guardar**. Ganancia solo para el dueño y los administradores.
3. **Enviar por WhatsApp** / **Copiar enlace** → el cliente la ve y toca **Aceptar cotización**; o **El cliente aceptó**.
4. Aceptada → valor del evento y plan de pagos. Cambios: **Nueva versión**.

![Cotización](manual/capturas/09_cotizacion_armar.png)

## 11. Contrato con firma (módulo)
**Generar contrato** → revisar (**Guardar cambios**) → **Enviar para firmar por WhatsApp** o **Dejar listo para firmar** → el cliente firma con el dedo (nombre, cédula, **Leí y acepto el contrato**, **Firmar contrato**). Con la reserva pagada pasa a Confirmado. QR y huella de verificación, **Anular este contrato**, plantillas con variables `{{cliente}}`, anexos por extras.

![Firma](manual/capturas/12_firmar_celular.png)

## 12. Pagos y cobros (base; tarjeta con Cobros en línea)
- Plan automático según las reglas (reserva, cuotas, saldo); **Armar el plan automático** / **Cambiar el plan a mano**.
- **Registrar un pago recibido** → **Guardar pago y generar recibo**. Al completar la reserva el evento se separa solo. Pagos se anulan, no se borran.
- Comprobantes del cliente: **Confirmar: el dinero llegó** / **Rechazar**. Garantía por daños aparte. Gastos y ganancia real del evento.
- **Cobros:** cobrado, por cobrar, vencido, comprobantes, cuotas vencidas y por vencer, garantías por devolver.

![Pagos](manual/capturas/13_pagos_evento.png)

## 13. Portal del cliente (módulos)
Enlace secreto sin claves: datos del evento, documentos, pagos (subir comprobante, pagar con tarjeta), invitados, cronograma, Ver en vivo. **Formulario del evento** (se guarda solo, hasta X días antes, **Listo, enviar al local**), **extras** (el local aprueba con **Aprobar y sumar al evento** o **No aprobar**) y **encuesta** de satisfacción con reseña en Google.

![Portal](manual/capturas/15_portal_celular.png)

## 14. Día del evento (módulo)
Cronograma (ejemplo por tipo, agregar momentos, PDF), **modo en vivo** (ahora, sigue, atraso), personal con su enlace (confirmó, asistió, pagado), proveedores del evento (módulo Proveedores), incidencias, mobiliario (módulo), montaje y menú, boda en vivo (módulo) y **Hoja del evento (PDF)**.

![Día del evento](manual/capturas/18_dia_evento.png)

## 15. Invitados con QR y plano (módulos)
**Agregar invitado** o **Pegar lista**, **Crear mesas**, **Invitar** por WhatsApp, invitación con QR, enlace para los novios, **Abrir modo puerta** (lee los QR), PDF y Excel. Plano del evento con mesas unidas a los invitados, **Sentar invitados**, **PDF para imprimir**.

![Invitados](manual/capturas/21_invitados.png)

## 16. Proveedores y compras (módulos)
Ficha (RUC, banco, crédito, documentos que vencen, bitácora), **Nueva compra o pedido de precio** (OC con PDF y QR), comparar precios, factura a mano o **Subir factura electrónica** (XML del SRI), pagos (cheque posfechado), **Por pagar** con antigüedad de saldos. Portal del proveedor («Ya llegué», subir factura). Incidencias y puntaje configurable.

![Por pagar](manual/capturas/26_por_pagar.png)

## 17. Reportes y metas
Periodos Este mes / Mes pasado / Este año / Otras fechas. Secciones: Ventas, Cobrado, Por cobrar, Ocupación (base); Conversión, Ganancia, Comisiones, Metas (módulo Metas); Satisfacción (módulo Formulario, extras y encuesta); Descargas para Excel (módulo Exportar). **Metas de ventas** del local y por vendedor.

## 18. Mi plan, módulos y demos
**Menú → Mi plan:** tus módulos encendidos. En el Básico dice «Tu plan trae 3 módulos a tu elección» y cuántos te quedan: los que elegiste dicen «Incluido · lo elegiste», los demás que pagas dicen «Extra», y mientras te queden por elegir, los que no tienes dicen «Puedes elegirlo en tu plan» con el botón **Elegir este módulo**. Si ya elegiste tus 3, los que no tienes dicen «Precio por cotización» y tienen **Pedir cotización** (también en la pantalla del módulo apagado y en cada plan); **Preguntar por WhatsApp** para renovar (Tukán te cotiza). Demos: **Solicitar demo** → llena todos los datos (nombre y apellido, nombre del negocio, celular o WhatsApp, dirección, ciudad y correo) → **la demo dura 3 días** y preparar la demo toma entre 5 y 10 minutos aproximadamente; cuando está lista llega al correo la clave, el manual y la guía de primeros pasos (revisa el spam). Viene con datos de ejemplo y todos los módulos. En **Inicio** de la demo está la tarjeta «Tu demo dura hasta el…» con **Descargar el manual** y **Descargar primeros pasos**; los mismos botones están siempre en **Menú → Ayuda**. Al terminar, «Tu demo terminó» y los datos quedan guardados.

**Pagar tu plan con tarjeta (si ves la sección «Pagar con tarjeta» en Mi plan):** sirve en la demo y si ya eres cliente. Ves los planes uno al lado del otro, con lo que incluye cada uno y su valor sin IVA → elige plan y cada cuánto pagas: cada mes, cada 6 meses (pagas 5, recibes 6) o cada año (pagas 10, recibes 12); sale marcado tu plan, cada mes → elige **Suscripción** (se cobra sola a tu tarjeta cada período, hasta que la canceles) o **Solo esta vez** → **Pagar con tarjeta** → se abre la página de pago segura. Los valores son sin IVA: el IVA se suma al pagar y la factura te llega al correo. Al aprobarse vuelves a Mi plan con «¡Pago recibido!» y tu plan se activa solo (la demo pasa a ser tu cuenta, sin perder nada). Si el pago no se completó, Mi plan lo dice y puedes intentar otra vez. Si ya tienes una suscripción con tarjeta, no se crea otra; un pago sin terminar se termina con **Pagar ahora** o se quita con **Cancelar este pago**. Si te agregan un módulo con la suscripción con tarjeta: desde el próximo cobro se cobra el valor nuevo y lo proporcional de los días que faltan se cobra aparte (enlace al correo y en Mi plan con **Pagar ahora**). Los módulos ya pagados no se quitan ni se baja del Completo al Básico mientras dure el período pagado. **Te sugerimos el Completo:** si con tus módulos pagas lo mismo o más que el Completo (o estás cerca), Mi plan lo avisa, también antes de pedir un módulo que te haría pasarlo. **Pasar al Completo cuando ya pagaste tu período:** bloque **Pasar al Completo** con la cuenta a la vista (días que faltan, hasta qué fecha y valor de la diferencia con IVA); pagas solo esa diferencia y tu vencimiento no cambia. Dos formas: **Pagar con tarjeta** (el plan cambia al aprobarse el pago) o **Enviar por WhatsApp** (mensaje listo para pagar por transferencia; el plan cambia cuando Tukán registra el pago). Si la diferencia es menor a un dólar (por ejemplo, si ya pagas lo mismo o más que el Completo), no se cobra: **Pasarme ahora (no se cobra)** y pasas en ese momento. Con suscripción con tarjeta, **Pasarme al Completo** te pasa ya: si cuesta más, lo proporcional se cobra aparte con **Pagar ahora**; si cuesta menos, rige desde el próximo cobro. Nadie pasa al Completo sin pagar; en la demo o con el período vencido se paga el Completo entero. Si no ves la sección, se paga como siempre (botón **Pagar** → WhatsApp). En la app de Google Play no aparece.

## 19. Ayuda e inteligencia artificial
- **Ayuda (base, todos los planes y cargos):** **Menú → Ayuda** → cuadro **¿Qué necesita hacer?** (hasta 500 letras) → **Preguntar**. Responde al instante y paso a paso con este manual. Las preguntas que ya se hicieron quedan guardadas (Tukán las revisa) y salen de inmediato. Hasta 10 preguntas por minuto. Si no sirvió: **WhatsApp 098 366 2181**.
- **Asistente IA (incluido en el plan Completo; en el Básico, «Pídalo y le cotizamos» en Mi plan):** en **Eventos** o **Nuevo evento** → **✨ Desde un mensaje de WhatsApp** → pega el mensaje del cliente («boda de 150 personas el 14 de febrero con DJ…») → **Proponer la cotización** → borrador con cliente, tipo, fecha, horas, invitados, espacio, paquete y productos de **tu catálogo** (lo que no tienes va en notas; lo que falta preguntar, en **Falta preguntarle al cliente**) → revisa → **Guardar evento y cotización** (evento en Consulta y cotización en borrador; no se envía nada al cliente).
- Si no se puede leer el mensaje automáticamente: «En este momento no pudimos procesar el texto automáticamente; puede hacerlo a mano aquí» con el enlace a **Nuevo evento**. Sin el módulo, el botón no aparece.
- Para Tukán: la IA se configura una vez en el servidor (`/etc/tukan-ia.env`, `bash deploy/configurar_ia.sh` del Panel Tukán Central). Sin ese archivo la Ayuda responde con las preguntas guardadas y el manual. Gasto por negocio y mes con tope (4,00 USD con el módulo, incluido o comprado aparte; 0,50 USD sin él; una demo, 0,50 USD en total aunque tenga todos los módulos; Tukán lo cambia desde el Panel con «Tope de IA»), en el Panel → Más → IA. Preguntas guardadas: Panel de TuEvento → **Preguntas IA**.

## 19b. Avisos por Telegram (módulo «Avisos por Telegram»)
Los avisos de TuEvento llegan a tu Telegram por el bot de **Tukán Software**: **un solo bot para todos los programas Tukán**, no uno distinto por programa.
- **Para conectarte** (cada persona del equipo, con su propio Telegram): **Menú → Mi cuenta → Conectar mi Telegram → Abrir Telegram y conectar** y en Telegram presiona **Iniciar**. El enlace sirve una sola vez; si caduca, genera otro. Para dejar de recibir avisos: **Desconectar Telegram**.
- **Qué te llega:** pagos, firmas, consultas nuevas, cuotas por cobrar y los seguimientos del día.
- Si usas **más de un programa Tukán**, conecta cada uno desde su pantalla; el bot es el mismo. Si no ves el botón, los avisos no están en tu plan o todavía no están activos en tu instalación: WhatsApp **098 366 2181**.

## 19c. Avisos de Tukán (módulo «Avisos de Tukán», incluido en todos los planes)
Tukán Software te manda **novedades, promociones, recordatorios y avisos urgentes**. Solo los ven el **dueño y los administradores**.
- **Ventana al entrar:** como máximo **una por día**. **Entendido** la cierra; **No mostrar más** evita que ese aviso vuelva. La **urgente** no se cierra hasta tocar **Entendido**.
- **Campanita 🔔** (arriba, junto a tu nombre): todos los avisos, con el número de los no leídos. **Marcar todo como leído** quita el número. Los recordatorios salen en una franja arriba, sin molestar.
- Si el Panel de Tukán no contesta, TuEvento funciona igual. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán lo puede apagar por cuenta. No se confunde con el menú **Avisos** (la lista interna de pagos, firmas y cuotas).
- Las demos (mientras duran), la app de iPhone y el súper usuario de Tukán mirando tu cuenta no muestran estos avisos.

## 19d. Bienvenida de Tukán (módulo «Bienvenida de Tukán», incluido en todos los planes)
Cuando creas tu cuenta, TuEvento te saluda con una ventana: **«Estamos para ayudarte en tus primeros pasos»**. Toca el botón verde de **WhatsApp** y escribes directo a Tukán Software (098 366 2181) con el mensaje ya listo. La ventana sale **una sola vez**; después queda un botoncito **💬 ¿Ayuda?** abajo a la izquierda durante los primeros 30 días (tiene una ✕ para ocultarlo).
- La ven el **dueño y los administradores**; vendedores, coordinadores y consulta no. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán la puede apagar por cuenta.

## 19e. 🔗 Achicar enlaces (módulo «Achicar enlaces», incluido en todos los planes)
Convierte un enlace largo (tu cotización, el portal del cliente, tu página) en uno corto como **ir.tukansoftware.com/abc2def** para WhatsApp, redes o un código QR. Está en el menú **Configuración → 🔗 Achicar enlaces** (en el celular: **Más**).
1. Pega el enlace largo, elige la dirección corta (ir.tukansoftware.com, ec.qfproducciones.com o ir.qfcorp.pro) y, si quieres, una palabra (por ejemplo **boda-ana**). Toca **Achicar**.
2. Toca **Copiar** o **QR**. Abajo quedan los últimos enlaces de tu negocio.
- Debajo de las cajas de texto con un enlace largo aparece el botón **🔗 Achicar enlaces**. Los botones **Enviar por WhatsApp** y los correos del programa salen solos con enlaces cortos (nunca los de contraseña o códigos).
- El dueño y los administradores cambian los **Ajustes** en la misma pantalla. No cuesta, no cuenta entre los módulos a elegir del plan Básico y Tukán lo puede apagar por cuenta. Si el acortador no contesta, todo sale con el enlace largo.

## 20. Preguntas frecuentes
- **¿Dos vendedores pueden vender la misma fecha?** No: lo impide la base de datos.
- **¿Cuándo se separa la fecha?** Al completar la reserva. Mientras está cotizada, se retiene (botón **Retener** para dar más días).
- **¿El comprobante subido ya cuenta?** Solo después de **Confirmar: el dinero llegó**.
- **¿Me equivoqué en un pago?** **Anular** con motivo.
- **¿El coordinador ve dinero?** No.
- **¿Olvidé mi contraseña?** El dueño o un administrador te da una **Nueva contraseña**; el dueño escribe a Tukán.
- **¿Dónde pregunto cómo se hace algo?** En **Menú → Ayuda** (capítulo 19).
- **¿Hace facturas electrónicas?** No; sí lee el XML de las facturas de tus proveedores.
- **¿Cuánto cuesta?** Depende de los módulos: escríbenos y te mandamos la cotización.

## Factura electrónica con TuFactura (Próximamente)
*9 nov 2026*

Con este módulo, cada pago confirmado de un evento sale como **factura electrónica autorizada por el SRI** y le llega al cliente por correo.

**Cómo se consigue**
- **TuFactura (facturación electrónica del SRI): Próximamente.**
- Cuando esté disponible, Tukán Software crea tu cuenta de TuFactura y enciende el módulo. Escríbenos por WhatsApp al 098 366 2181 y te avisamos.
- No viene en ningún plan ni en la demo.

**Conectar tu cuenta** (una sola vez, el administrador)
1. En TuFactura, abre **Configuración → Conexiones** y crea una clave para el punto de emisión que vas a usar. La clave empieza con `tf_`.
2. En TuEvento, abre **🧾 Factura electrónica**, pega la clave y toca **Conectar**. La clave se guarda cifrada y no se vuelve a mostrar.
3. Si quieres, marca **Facturar automático al cobrar**. Revisa también si tus precios ya traen IVA y la tarifa (15 %, 5 % o 0 %).

**Facturar**
- **A mano:** toca **Facturar**, en **Menú → Factura electrónica**.
- **Sola:** con «automático» encendido, cada cobro sale facturado al momento.
- La factura va a nombre de la cédula o el RUC del cliente. Si no los tiene, va a consumidor final.
- El total es exactamente lo que cobraste. Cuando la cuenta del SRI no lo permite, queda 1 centavo menos.
- El mismo cobro nunca se factura dos veces.
- El PDF autorizado se baja con un toque.


**Si algo falla**
- Si TuFactura o el SRI no responden, el cobro igual se guarda. La factura queda pendiente: toca **Reintentar las pendientes** o **Revisar**.
- Si apagas el módulo, las facturas hechas se quedan en TuFactura.
- Datos del cliente: país (Ecuador por defecto) y ciudad. Con cédula o RUC ecuatoriano válido siempre se factura con IVA; con otro país y sin cédula/RUC válido, la factura y el cobro Plux salen sin IVA.

## Súper usuario
El súper usuario de Tukán entra por el login normal del programa (también en la app de iPhone) escribiendo su correo, su clave y su código de 2 pasos del Panel Tukán. La clave y el código se revisan en el Panel Tukán; el programa no los guarda.
