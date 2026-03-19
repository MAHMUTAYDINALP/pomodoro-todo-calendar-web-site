document.addEventListener("DOMContentLoaded", () => {
    let selectedEvent = null;
    const modal = document.getElementById("event-modal");
    const closeModalBtn = document.getElementById("close-modal");
    const dateField = document.getElementById("modal-date");
    const dayField = document.getElementById("modal-day");
    const eventDateInput = document.getElementById("event-date");
    const eventForm = document.getElementById("event-form");
    const eventIdInput = document.getElementById("event_id");
    const isAdmin = document.getElementById("is-admin");

    const titleInput = document.getElementById("event-title");
    const descriptionInput = document.getElementById("event-description");

    document.querySelectorAll(".calendar-day").forEach(dayEl => {
        dayEl.addEventListener("click", () => {
            if (dayEl.classList.contains("empty")) {
                return;
            }
            const dayNumber = dayEl.querySelector("strong").textContent;
            const dayName = dayEl.querySelector(".day-name").textContent;
            const year = new URLSearchParams(window.location.search).get("year");
            const month = new URLSearchParams(window.location.search).get("month");
            const paddedMonth = String(month).padStart(2, '0');
            const paddedDay = String(dayNumber).padStart(2, '0');
            const dateString = `${year}-${paddedMonth}-${paddedDay}`;
            
            dateField.textContent = dayNumber;
            dayField.textContent = dayName;
            eventDateInput.value = dateString;
            eventIdInput.value = "";
            titleInput.value = "";
            descriptionInput.value = "";
            selectedEvent = null;

            modal.classList.remove("hidden");
            requestAnimationFrame(() => modal.classList.add("visible"));

            const baseURL = window.location.origin + '/proje/public';
            fetch(`${baseURL}/getEventsByDate?date=${dateString}`).then(response => response.json()).then(events => {
                const eventsList = document.getElementById("modal-events-list");
                eventsList.innerHTML = "";
                if (events.length === 0) {
                    eventsList.innerHTML = "<li>Etkinlik Yok</li>";
                    return;
                }
                events.forEach(event => {
                    const li = document.createElement("li");
                    li.classList.add("clickable");

                    const titleSpan = document.createElement("span");
                    titleSpan.textContent = event.Title;
                    titleSpan.style.flex = "1";
                    titleSpan.addEventListener("click", () => {
                        eventIdInput.value = event.Event_Id;
                        titleInput.value = event.Title;
                        descriptionInput.value = event.Description;
                        selectedEvent = event;
                    });
                    const deleteBtn = document.createElement("button");
                    deleteBtn.textContent = "🗑️";
                    deleteBtn.classList.add("delete-event-btn");
                    deleteBtn.addEventListener("click", (e) => {
                        e.stopPropagation();

                        if (event.User_Id === null && !isAdmin) {
                            alert("Bu etkinliği silemezsiniz.");
                            return;
                        }

                        if (confirm("Bu etkinlliği silmek istediğinize emin misiniz?")) {
                            fetch("/proje/public/deleteEvent", {
                                method: 'POST',
                                headers: {
                                    "Content-Type": "application/x-www-form-urlencoded",
                                    "X-Requested-With": "XMLHttpRequest"
                                },
                                body: `event_id=${event.Event_Id}`
                            }).then(res => res.json()).then(data => {
                                if (data.success) {
                                    li.remove();
                                }
                                else{
                                    alert("Silinemedi: " + data.message);
                                }
                            }).catch(err => {
                                console.error("Silme hatası: ", err);
                                alert("Bir hata oluştu.")
                            });
                        }
                    });
                    li.style.display = "flex";
                    li.style.justifyContent = "space-between";
                    li.style.alignItems = "center";

                    li.appendChild(titleSpan);
                    li.appendChild(deleteBtn);
                    eventsList.appendChild(li);
                });
            }).catch(error => {
                console.error("Etkinlik alınamadı: ", error);
            });
        });
    });
    closeModalBtn.addEventListener("click", () => {
        modal.classList.remove("visible");
        setTimeout(() => {
            modal.classList.add("hidden"),
            location.reload()
        }, 400);
    });
    eventForm.addEventListener("submit", (e) => {
        e.preventDefault();

        if (eventIdInput.value !== "") {
            if (selectedEvent && selectedEvent.User_Id === null && !isAdmin) {
                alert("Bu etkinliği değiştiremezsiniz.");
                return;
            }
        }

        const isNew = eventIdInput.value === "";
        const formData = new URLSearchParams();
        formData.append("event_id", eventIdInput.value);
        formData.append("title", titleInput.value);
        formData.append("description", descriptionInput.value);
        formData.append("event_date", eventDateInput.value);

        const url = isNew ? "/proje/public/addEvent" : "/proje/public/updateEvent";
        fetch(url, {
            method: 'POST',
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: formData
        }).then(response => response.json()).then(data => {
            if (data.success) {
                alert(isNew ? "Etkinlik eklendi." : "Etkinlik güncellendi.");
                location.reload();
            }
            else{
                alert((isNew ? "Ekleme" : "Güncelleme") + "başarısız: " + data.message);
            }
        }).catch(err => {
            console.error("Hata: ", err);
            alert("Bir hata oluştu.");
        });
    });
});