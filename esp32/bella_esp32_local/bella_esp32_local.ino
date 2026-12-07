#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <SPI.h>
#include <Adafruit_GFX.h>
#include <Adafruit_ILI9341.h>
#include <XPT2046_Touchscreen.h>

// =====================================================
// 1. WIFI + NETLIFY
// =====================================================
const char* WIFI_SSID = "YOUR_WIFI_NAME";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

const char* API_URL =
  "http://192.168.100.9/projet/bella_italiano/api/esp32.php";

const char* ESP32_TOKEN = "YOUR_API_TOKEN";

// =====================================================
// 2. PINS
// =====================================================
// TFT ILI9341
#define TFT_CS   15
#define TFT_DC   2
#define TFT_RST  4
// Touch XPT2046
#define TOUCH_CS 13
// SPI
#define SPI_SCK  18
#define SPI_MISO 19
#define SPI_MOSI 23
// LEDs
#define LED_GREEN 12
#define LED_RED   14
#define LED_BLUE  27
// Active buzzer
#define BUZZER_PIN 26

Adafruit_ILI9341 tft(TFT_CS, TFT_DC, TFT_RST);
XPT2046_Touchscreen touch(TOUCH_CS);

// =====================================================
// 3. TOUCH CALIBRATION
// =====================================================
// Valeurs de départ à ajuster si les touches ne correspondent
// pas aux boutons affichés sur ton écran.
#define TOUCH_X_MIN  200
#define TOUCH_X_MAX  3900
#define TOUCH_Y_MIN  200
#define TOUCH_Y_MAX  3900

// =====================================================
// 4. SETTINGS
// =====================================================
#define MAX_ORDERS 30
#define VISIBLE_ORDERS 2
const unsigned long POLL_INTERVAL = 4000;
const unsigned long READY_RETRY_INTERVAL = 3000;
const int TIMER_STEP = 60;       // 1 minute
const int MAX_PREP_SECONDS = 3600;

// =====================================================
// 5. ORDER STRUCTURE
// =====================================================
struct OrderInfo {
  String id;
  String tableNumber;
  String items;
  String orderTime;
  String status;
};

OrderInfo orders[MAX_ORDERS];
int orderCount = 0;
int selectedIndex = -1;
int scrollOffset = 0;

String activeOrderId = "";
String activeStatus = "";

int prepSeconds = 0;
bool timerRunning = false;
bool readySent = false;
bool buzzerAlreadyPlayed = false;
unsigned long timerStartMillis = 0;
unsigned long timerDurationMillis = 0;
int lastShownSeconds = -1;
unsigned long lastReadyTry = 0;
unsigned long lastPoll = 0;

// Touch state
bool touching = false;
int touchStartX = 0;
int touchStartY = 0;
int touchLastX = 0;
int touchLastY = 0;

// =====================================================
// 6. COLORS
// =====================================================
uint16_t COLOR_BG = ILI9341_BLACK;
uint16_t COLOR_PANEL = 0x2104;
uint16_t COLOR_GREEN = ILI9341_GREEN;
uint16_t COLOR_RED = ILI9341_RED;
uint16_t COLOR_BLUE = ILI9341_CYAN;
uint16_t COLOR_YELLOW = ILI9341_YELLOW;
uint16_t COLOR_WHITE = ILI9341_WHITE;
uint16_t COLOR_GREY = 0x7BEF;

// =====================================================
// 7. LED CONTROL
// =====================================================
void allLEDsOff() {
  digitalWrite(LED_GREEN, LOW);
  digitalWrite(LED_RED, LOW);
  digitalWrite(LED_BLUE, LOW);
}

void updateLED(String status) {
  allLEDsOff();
  if (status == "accepted") {
    digitalWrite(LED_GREEN, HIGH);
  }
  else if (status == "rejected") {
    digitalWrite(LED_RED, HIGH);
  }
  else if (status == "ready") {
    digitalWrite(LED_BLUE, HIGH);
  }
  // pending / preparing / paid = LEDs OFF
}

// =====================================================
// 8. BUZZER
// =====================================================
void buzzerReady() {
  digitalWrite(BUZZER_PIN, HIGH);
  delay(500);
  digitalWrite(BUZZER_PIN, LOW);
}

// =====================================================
// 9. WIFI CONNECTION
// =====================================================
void connectWiFi() {
  Serial.println();
  Serial.println("Connecting to WiFi...");
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 30) {
    delay(500);
    Serial.print(".");
    attempts++;
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println();
    Serial.println("WiFi connected!");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println();
    Serial.println("WiFi connection failed!");
  }
}

// =====================================================
// 10. API REQUEST
// =====================================================
bool apiRequest(
  String method,
  String body,
  String &response
) {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi disconnected!");
    return false;
  }

  WiFiClient client;   // HTTP simple (reseau local)
  HTTPClient https;

  if (!https.begin(client, API_URL)) {
    Serial.println("HTTPS begin failed!");
    return false;
  }

  https.addHeader("Content-Type", "application/json");
  https.addHeader("x-esp32-token", ESP32_TOKEN);

  int httpCode = -1;
  if (method == "GET") {
    httpCode = https.GET();
  } else {
    httpCode = https.POST(body);
  }

  response = https.getString();

  Serial.println("----------------------------");
  Serial.print("Method: ");
  Serial.println(method);
  Serial.print("HTTP Code: ");
  Serial.println(httpCode);
  Serial.print("Response: ");
  Serial.println(response);

  https.end();
  return (httpCode >= 200 && httpCode < 300);
}

// =====================================================
// 11. NUMERIC ORDER SORTING
// Order1, Order2, Order10
// =====================================================
int getOrderNumber(String id) {
  if (!id.startsWith("Order")) {
    return 999999;
  }
  return id.substring(5).toInt();
}

void sortOrders() {
  for (int i = 0; i < orderCount - 1; i++) {
    for (int j = 0; j < orderCount - i - 1; j++) {
      if (getOrderNumber(orders[j].id) >
          getOrderNumber(orders[j + 1].id)) {
        OrderInfo temp = orders[j];
        orders[j] = orders[j + 1];
        orders[j + 1] = temp;
      }
    }
  }
}

// =====================================================
// 12. FORMAT ORDER ITEMS
// =====================================================
String formatItems(JsonVariant items) {
  String result = "";

  if (items.is<JsonArray>()) {
    JsonArray arr = items.as<JsonArray>();
    for (JsonVariant item : arr) {
      if (result.length() > 0) {
        result += ", ";
      }
      if (item.is<JsonObject>()) {
        const char* name = item["name"] | "Item";
        int quantity = item["quantity"] | 1;
        result += String(quantity);
        result += "x ";
        result += String(name);
      } else {
        result += item.as<String>();
      }
    }
  }
  else if (items.is<JsonObject>()) {
    JsonObject obj = items.as<JsonObject>();
    for (JsonPair pair : obj) {
      if (result.length() > 0) {
        result += ", ";
      }
      result += String(pair.key().c_str());
    }
  }
  else {
    result = "Order items";
  }

  if (result.length() > 42) {
    result = result.substring(0, 42) + "...";
  }
  return result;
}

// =====================================================
// 13. FETCH PENDING ORDERS
// =====================================================
void fetchOrders() {
  String response;
  if (!apiRequest("GET", "", response)) {
    Serial.println("Cannot fetch orders!");
    return;
  }

  JsonDocument doc;
  DeserializationError error =
    deserializeJson(doc, response);
  if (error) {
    Serial.print("JSON error: ");
    Serial.println(error.c_str());
    return;
  }

  if (!doc["success"].as<bool>()) {
    Serial.println("API returned unsuccessful response!");
    return;
  }

  JsonObject receivedOrders = doc["orders"].as<JsonObject>();
  orderCount = 0;

  for (JsonPair pair : receivedOrders) {
    if (orderCount >= MAX_ORDERS) {
      break;
    }
    JsonObject order = pair.value().as<JsonObject>();
    String status = order["status"] | "";

    // The API returns pending orders only.
    if (status != "pending") {
      continue;
    }

    orders[orderCount].id = pair.key().c_str();
    orders[orderCount].tableNumber =
      order["tableNumber"] | "N/A";
    orders[orderCount].orderTime =
      order["orderTimeFormatted"] | "";
    orders[orderCount].items =
      formatItems(order["items"]);
    orders[orderCount].status = status;
    orderCount++;
  }

  // Important: sort after receiving all orders.
  sortOrders();

  // Highlight only the active order, if it is still in the list.
  selectedIndex = -1;
  for (int i = 0; i < orderCount; i++) {
    if (orders[i].id == activeOrderId) {
      selectedIndex = i;
      break;
    }
  }

  scrollOffset = constrain(
    scrollOffset,
    0,
    max(0, orderCount - VISIBLE_ORDERS)
  );

  drawScreen();
}

// =====================================================
// 14. POST ACTION
// =====================================================
bool sendAction(String action, int seconds = 0) {
  if (activeOrderId == "") {
    Serial.println("No active order selected!");
    return false;
  }

  JsonDocument doc;
  doc["action"] = action;
  doc["orderId"] = activeOrderId;
  if (action == "start") {
    doc["prepSeconds"] = seconds;
  }

  String body;
  serializeJson(doc, body);

  Serial.println();
  Serial.print("Sending action: ");
  Serial.println(action);
  Serial.print("Order ID: ");
  Serial.println(activeOrderId);

  String response;
  bool success = apiRequest("POST", body, response);
  if (!success) {
    Serial.println("Action failed!");
    return false;
  }

  JsonDocument result;
  if (deserializeJson(result, response)) {
    Serial.println("Invalid API response!");
    return false;
  }

  if (!result["success"].as<bool>()) {
    Serial.println("API action unsuccessful!");
    return false;
  }

  Serial.println("Action successful!");
  return true;
}

// =====================================================
// 15. SELECT ORDER
// =====================================================
void selectOrderAt(int index) {
  // Finish the current order before selecting another one.
  if (activeStatus == "accepted" || activeStatus == "preparing") {
    Serial.println("Finish the current order first!");
    return;
  }
  if (index < 0 || index >= orderCount) {
    return;
  }

  selectedIndex = index;
  activeOrderId = orders[index].id;
  activeStatus = orders[index].status;
  prepSeconds = 0;
  timerRunning = false;
  readySent = false;

  updateLED(activeStatus);
  Serial.print("Selected order: ");
  Serial.println(activeOrderId);
  drawScreen();
}

// =====================================================
// 16. ACCEPT ORDER
// =====================================================
void acceptOrder() {
  if (activeOrderId == "" || activeStatus != "pending") {
    return;
  }
  Serial.println("BUTTON: ACCEPT");
  if (sendAction("accept")) {
    activeStatus = "accepted";
    prepSeconds = 0;
    timerRunning = false;
    updateLED("accepted");
    drawScreen();
    fetchOrders();
  }
}

// =====================================================
// 17. REJECT ORDER
// =====================================================
void rejectOrder() {
  if (activeOrderId == "" || activeStatus != "pending") {
    return;
  }
  Serial.println("BUTTON: REJECT");
  if (sendAction("reject")) {
    activeStatus = "rejected";
    timerRunning = false;
    updateLED("rejected");
    drawScreen();
    fetchOrders();
  }
}

// =====================================================
// 18. TIMER PLUS / MINUS
// =====================================================
void increaseTimer() {
  if (activeStatus != "accepted" || timerRunning) {
    return;
  }
  if (prepSeconds + TIMER_STEP <= MAX_PREP_SECONDS) {
    prepSeconds += TIMER_STEP;
    Serial.print("Timer: ");
    Serial.println(prepSeconds);
    drawTimer();
  }
}

void decreaseTimer() {
  if (activeStatus != "accepted" || timerRunning) {
    return;
  }
  if (prepSeconds >= TIMER_STEP) {
    prepSeconds -= TIMER_STEP;
    Serial.print("Timer: ");
    Serial.println(prepSeconds);
    drawTimer();
  }
}

// =====================================================
// 19. START PREPARATION
// =====================================================
void startPreparation() {
  if (activeOrderId == "") {
    return;
  }
  if (activeStatus != "accepted") {
    Serial.println("Order must be accepted first!");
    return;
  }
  if (prepSeconds <= 0) {
    Serial.println("Set preparation time first!");
    return;
  }

  Serial.println("BUTTON: START");
  if (sendAction("start", prepSeconds)) {
    activeStatus = "preparing";
    timerDurationMillis =
      (unsigned long)prepSeconds * 1000UL;
    timerStartMillis = millis();
    timerRunning = true;
    readySent = false;
    buzzerAlreadyPlayed = false;
    lastShownSeconds = -1;
    updateLED("preparing");
    drawScreen();
  }
}

// =====================================================
// 20. TIMER DISPLAY
// =====================================================
int getRemainingSeconds() {
  if (!timerRunning) {
    return prepSeconds;
  }
  unsigned long elapsed = millis() - timerStartMillis;
  if (elapsed >= timerDurationMillis) {
    return 0;
  }
  return (timerDurationMillis - elapsed + 999) / 1000;
}

void drawTimer() {
  int remaining = getRemainingSeconds();
  int minutes = remaining / 60;
  int seconds = remaining % 60;
  char timeText[10];
  sprintf(timeText, "%02d:%02d", minutes, seconds);

  tft.fillRect(0, 139, 320, 40, COLOR_BG);
  tft.setTextSize(2);
  tft.setTextColor(COLOR_WHITE);
  tft.setCursor(8, 151);
  tft.print("TIME:");
  tft.setTextColor(COLOR_YELLOW);
  tft.setCursor(83, 151);
  tft.print(timeText);

  // Minus button
  tft.fillRoundRect(
    176, 142, 43, 32, 5, COLOR_RED
  );
  tft.setTextColor(COLOR_WHITE);
  tft.setCursor(192, 149);
  tft.print("-");

  // Plus button
  tft.fillRoundRect(
    228, 142, 43, 32, 5, COLOR_GREEN
  );
  tft.setCursor(244, 149);
  tft.print("+");
}

// =====================================================
// 21. TIMER FINISHED -> READY
// =====================================================
void markOrderReady() {
  if (readySent) {
    return;
  }
  if (activeStatus != "preparing") {
    return;
  }

  Serial.println("Timer finished!");
  if (sendAction("ready")) {
    activeStatus = "ready";
    timerRunning = false;
    prepSeconds = 0;
    readySent = true;
    updateLED("ready");
    if (!buzzerAlreadyPlayed) {
      buzzerReady();
      buzzerAlreadyPlayed = true;
    }
    drawScreen();
  } else {
    Serial.println("READY request failed; will retry.");
  }
}

void updateTimer() {
  if (!timerRunning) {
    return;
  }
  int remaining = getRemainingSeconds();

  // Redraw only when the displayed value changes.
  if (remaining != lastShownSeconds) {
    lastShownSeconds = remaining;
    drawTimer();
  }

  // timerRunning stays true until the request succeeds.
  if (remaining <= 0 &&
      millis() - lastReadyTry >= READY_RETRY_INTERVAL) {
    lastReadyTry = millis();
    markOrderReady();
  }
}

// =====================================================
// 22. DRAW HEADER
// =====================================================
void drawHeader() {
  tft.fillRect(0, 0, 320, 29, 0x18E3);
  tft.setTextSize(2);
  tft.setTextColor(COLOR_WHITE);
  tft.setCursor(8, 7);
  tft.print("BELLA ITALIANO");

  tft.setTextSize(1);
  tft.setCursor(244, 10);
  if (WiFi.status() == WL_CONNECTED) {
    tft.setTextColor(COLOR_GREEN);
    tft.print("ONLINE");
  } else {
    tft.setTextColor(COLOR_RED);
    tft.print("OFFLINE");
  }
}

// =====================================================
// 23. DRAW ORDERS LIST
// =====================================================
void drawOrdersList() {
  tft.fillRect(0, 30, 320, 84, COLOR_BG);
  tft.setTextSize(1);
  tft.setTextColor(COLOR_YELLOW);
  tft.setCursor(7, 32);
  tft.print("ORDERS");

  for (int i = 0; i < VISIBLE_ORDERS; i++) {
    int index = scrollOffset + i;
    int y = 44 + i * 34;
    if (index >= orderCount) continue;

    bool selected = (index == selectedIndex);
    uint16_t borderColor = selected ? COLOR_GREEN : COLOR_GREY;

    tft.fillRoundRect(5, y, 310, 31, 4, COLOR_PANEL);
    tft.drawRoundRect(5, y, 310, 31, 4, borderColor);

    tft.setTextColor(COLOR_WHITE);
    tft.setTextSize(1);
    tft.setCursor(11, y + 5);
    tft.print(orders[index].id);
    tft.setCursor(100, y + 5);
    tft.print("Client ");
    tft.print(orders[index].tableNumber);

    tft.setTextColor(COLOR_YELLOW);
    tft.setCursor(11, y + 18);
    String itemLine = orders[index].items;
    if (itemLine.length() > 47) itemLine = itemLine.substring(0, 47) + "...";
    tft.print(itemLine);
  }

  if (orderCount == 0) {
    tft.setTextColor(COLOR_GREY);
    tft.setTextSize(2);
    tft.setCursor(70, 76);
    tft.print("NO ORDERS");
  }

  if (orderCount > VISIBLE_ORDERS) {
    tft.setTextSize(1);
    tft.setTextColor(COLOR_GREY);
    tft.setCursor(260, 33);
    tft.print(scrollOffset + 1);
    tft.print("/");
    tft.print(orderCount);
  }
}

// =====================================================
// 24. DRAW ACTIVE ORDER
// =====================================================
void drawActiveOrder() {
  tft.fillRect(0, 115, 320, 24, COLOR_BG);
  tft.setTextSize(1);

  if (activeOrderId == "") {
    tft.setTextColor(COLOR_GREY);
    tft.setCursor(8, 123);
    tft.print("Select an order");
    return;
  }

  tft.setTextColor(COLOR_WHITE);
  tft.setCursor(8, 123);
  tft.print(activeOrderId);
  tft.setCursor(105, 123);

  if (activeStatus == "pending") {
    tft.setTextColor(COLOR_YELLOW);
    tft.print("PENDING");
  }
  else if (activeStatus == "accepted") {
    tft.setTextColor(COLOR_GREEN);
    tft.print("ACCEPTED");
  }
  else if (activeStatus == "rejected") {
    tft.setTextColor(COLOR_RED);
    tft.print("REJECTED");
  }
  else if (activeStatus == "preparing") {
    tft.setTextColor(COLOR_YELLOW);
    tft.print("PREPARING");
  }
  else if (activeStatus == "ready") {
    tft.setTextColor(COLOR_BLUE);
    tft.print("READY");
  }
  else if (activeStatus == "paid") {
    tft.setTextColor(COLOR_GREEN);
    tft.print("PAID");
  }
}

// =====================================================
// 25. DRAW ACTION BUTTONS
// =====================================================
void drawActionButtons() {
  tft.fillRect(0, 180, 320, 60, COLOR_BG);

  // Default buttons
  if (activeStatus == "pending") {
    tft.fillRoundRect(
      5, 187, 150, 45, 5, COLOR_GREEN
    );
    tft.fillRoundRect(
      165, 187, 150, 45, 5, COLOR_RED
    );
    tft.setTextSize(2);
    tft.setTextColor(COLOR_WHITE);
    tft.setCursor(44, 202);
    tft.print("ACCEPT");
    tft.setCursor(207, 202);
    tft.print("REJECT");
  }
  else if (activeStatus == "accepted") {
    tft.fillRoundRect(
      5, 187, 310, 45, 5, COLOR_GREEN
    );
    tft.setTextSize(2);
    tft.setTextColor(COLOR_WHITE);
    tft.setCursor(124, 202);
    tft.print("START");
  }
  else if (activeStatus == "preparing") {
    tft.fillRoundRect(
      5, 187, 310, 45, 5, COLOR_YELLOW
    );
    tft.setTextSize(2);
    tft.setTextColor(ILI9341_BLACK);
    tft.setCursor(110, 202);
    tft.print("COOKING");
  }
  else if (activeStatus == "ready") {
    tft.fillRoundRect(
      5, 187, 310, 45, 5, COLOR_BLUE
    );
    tft.setTextSize(2);
    tft.setTextColor(ILI9341_BLACK);
    tft.setCursor(120, 202);
    tft.print("READY!");
  }
  else if (activeStatus == "rejected") {
    tft.setTextSize(2);
    tft.setTextColor(COLOR_RED);
    tft.setCursor(95, 202);
    tft.print("REJECTED");
  }
  else {
    tft.setTextSize(1);
    tft.setTextColor(COLOR_GREY);
    tft.setCursor(100, 205);
    tft.print("NO ACTIVE ORDER");
  }
}

// =====================================================
// 26. DRAW COMPLETE SCREEN
// =====================================================
void drawScreen() {
  tft.fillScreen(COLOR_BG);
  drawHeader();
  drawOrdersList();
  drawActiveOrder();
  drawTimer();
  drawActionButtons();
}

// =====================================================
// 27. TOUCH COORDINATES
// =====================================================
void getScreenCoordinates(
  TS_Point point,
  int &x,
  int &y
) {
  // X is mirrored on this screen: output goes from 320 to 0.
  x = map(
    point.x,
    TOUCH_X_MIN,
    TOUCH_X_MAX,
    320,
    0
  );
  y = map(
    point.y,
    TOUCH_Y_MIN,
    TOUCH_Y_MAX,
    0,
    240
  );
  x = constrain(x, 0, 319);
  y = constrain(y, 0, 239);
}

// =====================================================
// 28. HANDLE TAP
// =====================================================
void handleTap(int x, int y) {
  Serial.println("--------------------");
  Serial.print("Touch X: ");
  Serial.println(x);
  Serial.print("Touch Y: ");
  Serial.println(y);

  // Order selection
  if (y >= 44 && y <= 110) {
    int row = (y - 44) / 34;
    if (row >= 0 && row < VISIBLE_ORDERS) {
      int index = scrollOffset + row;
      if (index < orderCount) {
        selectOrderAt(index);
        return;
      }
    }
  }

  // Timer minus
  if (y >= 142 && y <= 176 &&
      x >= 176 && x <= 219) {
    Serial.println("BUTTON: TIMER MINUS");
    decreaseTimer();
    return;
  }

  // Timer plus
  if (y >= 142 && y <= 176 &&
      x >= 228 && x <= 271) {
    Serial.println("BUTTON: TIMER PLUS");
    increaseTimer();
    return;
  }

  // Accept
  if (activeStatus == "pending" &&
      y >= 187 && y <= 235 &&
      x >= 5 && x <= 155) {
    acceptOrder();
    return;
  }

  // Reject
  if (activeStatus == "pending" &&
      y >= 187 && y <= 235 &&
      x >= 165 && x <= 315) {
    rejectOrder();
    return;
  }

  // Start
  if (activeStatus == "accepted" &&
      y >= 187 && y <= 235) {
    startPreparation();
    return;
  }
}

// =====================================================
// 29. TOUCH + SWIPE SCROLL
// =====================================================
void handleTouch() {
  bool isTouched = touch.touched();

  if (isTouched) {
    TS_Point point = touch.getPoint();
    int x, y;
    getScreenCoordinates(point, x, y);

    if (!touching) {
      touching = true;
      touchStartX = x;
      touchStartY = y;
      touchLastX = x;
      touchLastY = y;

      Serial.print("RAW TOUCH X=");
      Serial.print(point.x);
      Serial.print(" Y=");
      Serial.print(point.y);
      Serial.print(" | SCREEN X=");
      Serial.print(x);
      Serial.print(" Y=");
      Serial.println(y);
    } else {
      touchLastX = x;
      touchLastY = y;
    }
  } else if (touching) {
    touching = false;
    int deltaY = touchLastY - touchStartY;
    int deltaX = touchLastX - touchStartX;

    // Vertical swipe: scroll orders
    if (abs(deltaY) > 25 && abs(deltaY) > abs(deltaX)) {
      if (deltaY < 0) {
        scrollOffset++;
      } else {
        scrollOffset--;
      }
      int maxOffset =
        max(0, orderCount - VISIBLE_ORDERS);
      scrollOffset = constrain(
        scrollOffset,
        0,
        maxOffset
      );
      Serial.print("Scroll offset: ");
      Serial.println(scrollOffset);
      drawScreen();
    } else {
      // Use the starting point for a tap.
      handleTap(touchStartX, touchStartY);
    }
  }
}

// =====================================================
// 30. SETUP
// =====================================================
void setup() {
  Serial.begin(115200);

  pinMode(LED_GREEN, OUTPUT);
  pinMode(LED_RED, OUTPUT);
  pinMode(LED_BLUE, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  allLEDsOff();
  digitalWrite(BUZZER_PIN, LOW);

  SPI.begin(
    SPI_SCK,
    SPI_MISO,
    SPI_MOSI
  );

  tft.begin();
  tft.setRotation(1);
  touch.begin();
  touch.setRotation(1);

  drawScreen();
  tft.setTextColor(COLOR_WHITE);
  tft.setTextSize(2);
  tft.setCursor(65, 105);
  tft.print("CONNECTING...");

  connectWiFi();
  if (WiFi.status() == WL_CONNECTED) {
    fetchOrders();
  } else {
    drawScreen();
  }
  lastPoll = millis();
}

// =====================================================
// 31. MAIN LOOP
// =====================================================
void loop() {
  handleTouch();
  updateTimer();

  // Poll pending orders. Paused while the chef sets the timer,
  // so the HTTPS request does not block the + / - buttons.
  if (activeStatus != "accepted" &&
      millis() - lastPoll >= POLL_INTERVAL) {
    lastPoll = millis();
    if (WiFi.status() != WL_CONNECTED) {
      connectWiFi();
    }
    if (WiFi.status() == WL_CONNECTED) {
      fetchOrders();
    }
  }

  delay(10);
}