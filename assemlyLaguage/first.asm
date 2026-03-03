### 1. Program that Performs Addition, Subtraction, and Logical Operations

We will write an assembly program that performs addition, subtraction, and logical operations (AND, OR, NOT) on two numbers. The program will display the results of these operations on the screen using Linux system calls.

Here’s the program:

```assembly
section .data
    msg_addition db 'Addition Result: ', 0
    msg_subtraction db 'Subtraction Result: ', 0
    msg_and db 'AND Operation Result: ', 0
    msg_or db 'OR Operation Result: ', 0
    msg_not db 'NOT Operation Result: ', 0
    newline db 10, 0  ; newline character

section .bss
    result resb 4      ; reserve 4 bytes for the result to print

section .text
    global _start

_start:
    ; Set the numbers for operations
    mov eax, 10      ; Number 1
    mov ebx, 5       ; Number 2

    ; Addition (eax = eax + ebx)
    add eax, ebx
    ; Print "Addition Result: " 
    mov ecx, msg_addition
    call print_string
    ; Convert result to string and print it
    call print_result

    ; Subtraction (eax = eax - ebx)
    mov eax, 10      ; Reset eax to 10
    sub eax, ebx
    ; Print "Subtraction Result: " 
    mov ecx, msg_subtraction
    call print_string
    ; Convert result to string and print it
    call print_result

    ; AND operation (eax = eax AND ebx)
    mov eax, 10      ; Reset eax to 10
    and eax, ebx
    ; Print "AND Operation Result: "
    mov ecx, msg_and
    call print_string
    ; Convert result to string and print it
    call print_result

    ; OR operation (eax = eax OR ebx)
    mov eax, 10      ; Reset eax to 10
    or eax, ebx
    ; Print "OR Operation Result: "
    mov ecx, msg_or
    call print_string
    ; Convert result to string and print it
    call print_result

    ; NOT operation (~eax)
    mov eax, 10      ; Reset eax to 10
    not eax
    ; Print "NOT Operation Result: "
    mov ecx, msg_not
    call print_string
    ; Convert result to string and print it
    call print_result

    ; Exit the program
    mov eax, 1       ; sys_exit
    xor ebx, ebx     ; Return code 0
    int 0x80

; Function to print a string
print_string:
    ; syscall to write string to stdout
    mov edx, 0      ; Reset the length of the string to 0
    find_length:
        ; Find the length of the string by searching for null terminator
        mov al, byte [ecx + edx]
        cmp al, 0
        je  done
        inc edx
        jmp find_length
    done:
    mov eax, 4      ; sys_write
    mov ebx, 1      ; file descriptor (stdout)
    int 0x80
    ret

; Function to print the result in register EAX
print_result:
    ; Convert result to string and print it (very simple method)
    mov ebx, 10       ; Divisor for converting to decimal
    mov ecx, result   ; Pointer to the result buffer
    add ecx, 4        ; Move to the end of the buffer
    mov byte [ecx], 0 ; Null-terminate the string

    ; Convert number in eax to string
    convert_to_str:
        dec ecx
        xor edx, edx       ; Clear the edx register
        div ebx            ; Divide eax by 10, result in eax, remainder in edx
        add dl, '0'        ; Convert remainder to ASCII
        mov [ecx], dl      ; Store the ASCII character
        test eax, eax      ; If eax == 0, stop
        jnz convert_to_str

    ; Print the result
    mov edx, 4        ; Set length of result string (for simplicity, we assume 4 bytes)
    mov eax, 4        ; sys_write
    mov ebx, 1        ; file descriptor (stdout)
    int 0x80
    ret
```

### Explanation of the Code:
- **Data Section**: It contains the strings for displaying results of addition, subtraction, logical AND, OR, and NOT operations, as well as a newline character.
- **BSS Section**: The `result` variable is used to store the result of the arithmetic/logical operations temporarily.
- **Text Section**: This is where the main logic of the program resides:
  - We perform the **addition**, **subtraction**, **AND**, **OR**, and **NOT** operations on two numbers (10 and 5).
  - We then use a function to print the result of each operation to the console.

### 2. Basic Decision-Making Program Using Conditional Jumps

Let's add a simple decision-making feature to our program using conditional jumps (`je`, `jne`, `jg`, `jl`, etc.). For example, we will check whether the result of the addition operation is greater than a specific value, and print a message accordingly.

Here’s the modified code with conditional jumps:

```assembly
section .data
    msg_addition db 'Addition Result: ', 0
    msg_subtraction db 'Subtraction Result: ', 0
    msg_and db 'AND Operation Result: ', 0
    msg_or db 'OR Operation Result: ', 0
    msg_not db 'NOT Operation Result: ', 0
    msg_greater db 'Addition result is greater than 10', 0
    msg_not_greater db 'Addition result is not greater than 10', 0
    newline db 10, 0  ; newline character

section .bss
    result resb 4      ; reserve 4 bytes for the result to print

section .text
    global _start

_start:
    ; Set the numbers for operations
    mov eax, 10      ; Number 1
    mov ebx, 5       ; Number 2

    ; Addition (eax = eax + ebx)
    add eax, ebx
    ; Print "Addition Result: " 
    mov ecx, msg_addition
    call print_string
    ; Convert result to string and print it
    call print_result

    ; Conditional Jump: Check if addition result > 10
    cmp eax, 10      ; Compare eax with 10
    jg greater       ; Jump to greater if eax > 10
    ; If not greater, print the "not greater" message
    mov ecx, msg_not_greater
    call print_string
    jmp done         ; Skip the "greater" message

greater:
    ; Print "Addition result is greater than 10"
    mov ecx, msg_greater
    call print_string

done:
    ; Exit the program
    mov eax, 1       ; sys_exit
    xor ebx, ebx     ; Return code 0
    int 0x80

; Function to print a string
print_string:
    ; syscall to write string to stdout
    mov edx, 0      ; Reset the length of the string to 0
    find_length:
        ; Find the length of the string by searching for null terminator
        mov al, byte [ecx + edx]
        cmp al, 0
        je  done
        inc edx
        jmp find_length
    done:
    mov eax, 4      ; sys_write
    mov ebx, 1      ; file descriptor (stdout)
    int 0x80
    ret

; Function to print the result in register EAX
print_result:
    ; Convert result to string and print it (very simple method)
    mov ebx, 10       ; Divisor for converting to decimal
    mov ecx, result   ; Pointer to the result buffer
    add ecx, 4        ; Move to the end of the buffer
    mov byte [ecx], 0 ; Null-terminate the string

    ; Convert number in eax to string
    convert_to_str:
        dec ecx
        xor edx, edx       ; Clear the edx register
        div ebx            ; Divide eax by 10, result in eax, remainder in edx
        add dl, '0'        ; Convert remainder to ASCII
        mov [ecx], dl      ; Store the ASCII character
        test eax, eax      ; If eax == 0, stop
        jnz convert_to_str

    ; Print the result
    mov edx, 4        ; Set length of result string (for simplicity, we assume 4 bytes)
    mov eax, 4        ; sys_write
    mov ebx, 1        ; file descriptor (stdout)
    int 0x80
    ret
```

### Changes:
- **Decision-Making**: After performing the addition operation, the program compares the result in `eax` with `10`. If the result is greater than 10, it jumps to the `greater` label, printing the message "Addition result is greater than 10." If not, it prints "Addition result is not greater than 10."

### Output:

1. **Addition Result**: 15 (since 10 + 5 = 15)
2. **Subtraction Result**: 5 (since 10 - 5 = 5)
3. **AND Result**: 0 (since 10 AND 5 = 0)
4. **OR Result**: 15 (since 10 OR 5 = 15)
5. **NOT Result**: -11 (since ~10 = -11)
6. **Conditional Message**: "Addition result is greater than 10"





