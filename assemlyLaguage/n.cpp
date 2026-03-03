#include <iostream>
using namespace std;

// Base class Car
class Car {
public:
    string brand;
    string model;

    Car(string b, string m) {
        brand = b;
        model = m;
    }

    // Method to display basic car details
    virtual void displayDetails() {
        cout << "Car Brand: " << brand << endl;
        cout << "Car Model: " << model << endl;
    }
};

// Derived class ElectricCar
class ElectricCar : public Car {
public:
    // New attribute specific to ElectricCar
    int batteryCapacity; // in kWh

    ElectricCar(string b, string m, int battery) : Car(b, m) {
        batteryCapacity = battery;
    }

    // Overriding displayDetails() method for ElectricCar
    void displayDetails() override {
        cout << "Electric Car Brand: " << brand << endl;
        cout << "Electric Car Model: " << model << endl;
        cout << "Battery Capacity: " << batteryCapacity << " kWh" << endl;
    }
};

int main() {
    // Create an ElectricCar object
    ElectricCar eCar("Tesla", "Model S", 100);

    // Call the displayDetails() method of ElectricCar
    eCar.displayDetails();

    return 0;
}










